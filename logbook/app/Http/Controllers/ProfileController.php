<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Buat Profil.
     */
    public function create(Request $request): View
    {
        $user = $request->user()->load([
            'department',
            'divisionRelation',
        ]);

        return view('profile.create', [
            'user' => $user,
            'stats' => $this->buildUserStats($user),
        ]);
    }

    /**
     * Menyimpan data profil baru.
     * Email tidak boleh diubah melalui fungsi ini.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->saveProfileData($request, $request->user());

        return Redirect::route('profile.edit')
            ->with('status', 'profile-created');
    }

    /**
     * Menampilkan halaman Edit Profil.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->load([
            'department',
            'divisionRelation',
        ]);

        return view('profile.edit', [
            'user' => $user,
            'stats' => $this->buildUserStats($user),
        ]);
    }

    /**
     * Memperbarui data profil.
     * Perubahan email hanya boleh melalui verifikasi OTP.
     */
    public function update(Request $request): RedirectResponse
    {
        $this->saveProfileData($request, $request->user());

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Menampilkan detail profil pengguna.
     */
    public function show(Request $request): View
    {
        $user = $request->user()->load([
            'department',
            'divisionRelation',
        ]);

        return view('profile.show', [
            'user' => $user,
            'stats' => $this->buildUserStats($user),
        ]);
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Ringkasan statistik aktivitas user untuk ditampilkan pada halaman profil.
     */
    private function buildUserStats($user): array
    {
        return [
            'total_logbooks' => $user->logbooks()->count(),
            'approved_logbooks' => $user->logbooks()->where('status', 'approved')->count(),
            'pending_logbooks' => $user->logbooks()->where('status', 'pending')->count(),
            'total_tasks' => $user->assignedTasks()->count(),
        ];
    }

    /**
     * Validasi dan simpan perubahan biodata serta foto profil ke mysql_auth & storage public.
     */
    private function saveProfileData(Request $request, $user): void
    {
        $this->assertValidProfilePhotoUpload();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'asal' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'join_date' => ['nullable', 'date', 'before_or_equal:today'],
            'remove_profile_photo' => ['nullable', 'boolean'],
            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'join_date.before_or_equal' => 'Tanggal masuk tidak boleh melebihi hari ini.',
            'profile_photo.uploaded' => 'Foto profil gagal diunggah (ukuran melebihi batas server ' . (ini_get('upload_max_filesize') ?: '2M') . ').',
            'profile_photo.image' => 'Foto profil harus berupa gambar yang valid.',
            'profile_photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WebP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 5 MB.',
        ]);

        try {
            $authSchema = \Illuminate\Support\Facades\Schema::connection('mysql_auth');
            if ($authSchema->hasTable('users') && !$authSchema->hasColumn('users', 'join_date')) {
                $authSchema->table('users', function (\Illuminate\Database\Schema\Blueprint $table) use ($authSchema) {
                    if ($authSchema->hasColumn('users', 'join_year')) {
                        $table->date('join_date')->nullable()->after('join_year');
                    } else {
                        $table->date('join_date')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {
        }

        $asalValue = $validated['asal'] ?? $validated['alamat'] ?? null;

        $fillData = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'asal' => $asalValue,
            'birth_date' => $validated['birth_date'] ?? null,
            'join_date' => $validated['join_date'] ?? null,
        ];

        if (!empty($validated['join_date'])) {
            $fillData['join_year'] = \Illuminate\Support\Carbon::parse($validated['join_date'])->year;
        }

        $user->fill($fillData);

        $oldPhoto = $user->profile_photo;
        $newPhotoPath = null;
        $shouldDeleteOldPhoto = false;

        if ($request->hasFile('profile_photo')) {
            Storage::disk('public')->makeDirectory('profile-photos');
            $newPhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $newPhotoPath;
            $shouldDeleteOldPhoto = !empty($oldPhoto);
        } elseif ($request->boolean('remove_profile_photo') && !empty($oldPhoto)) {
            $user->profile_photo = null;
            $shouldDeleteOldPhoto = true;
        }

        try {
            $user->save();

            if ($shouldDeleteOldPhoto && $oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }

            try {
                \App\Services\BirthdayNotificationService::checkAndDispatchTodayBirthdays();
            } catch (\Throwable $e) {
            }

            try {
                \App\Services\WorkAnniversaryNotificationService::checkAndDispatchTodayAnniversaries();
            } catch (\Throwable $e) {
            }
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }
    }

    /**
     * Tangkap error upload PHP mentah untuk profile_photo agar memberi pesan jelas.
     */
    private function assertValidProfilePhotoUpload(): void
    {
        if (!isset($_FILES['profile_photo']['error'])) {
            return;
        }

        $code = (int) $_FILES['profile_photo']['error'];
        if ($code === UPLOAD_ERR_OK || $code === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $limit = ini_get('upload_max_filesize') ?: '2M';
        $message = match ($code) {
            UPLOAD_ERR_INI_SIZE => "Ukuran foto profil melebihi batas server ({$limit}). Gunakan foto lebih kecil atau tunggu kompresi selesai.",
            UPLOAD_ERR_FORM_SIZE => 'Ukuran foto profil melebihi batas form.',
            UPLOAD_ERR_PARTIAL => 'Foto profil hanya terunggah sebagian. Silakan coba lagi.',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload di server tidak tersedia.',
            UPLOAD_ERR_CANT_WRITE => 'Server gagal menyimpan sementara foto profil ke disk.',
            default => "Foto profil gagal diunggah (kode error PHP: {$code}).",
        };

        throw ValidationException::withMessages([
            'profile_photo' => [$message],
        ]);
    }
}
