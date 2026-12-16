<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Services\LogbookDocumentationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KepalaDivisiMyLogbookController extends Controller
{
    public function __construct(
        private readonly LogbookDocumentationService $documentationService
    ) {}
    /**
     * Menampilkan daftar logbook pribadi milik Kepala Divisi yang sedang login.
     */
    public function index()
    {
        $user = auth()->user();

        $logbooks = Logbook::with(['reviewer'])
            ->where('user_id', $user->id)
            ->latest('date')
            ->latest('id')
            ->paginate(10);

        $totalLogbooks = Logbook::where('user_id', $user->id)->count();
        $pendingCount = Logbook::where('user_id', $user->id)->where('status', 'pending')->count();
        $approvedCount = Logbook::where('user_id', $user->id)->where('status', 'approved')->count();
        $revisionCount = Logbook::where('user_id', $user->id)->where('status', 'revision')->count();

        return view('kepala-divisi.my-logbooks.index', compact(
            'logbooks',
            'totalLogbooks',
            'pendingCount',
            'approvedCount',
            'revisionCount'
        ));
    }

    /**
     * Menampilkan form tambah logbook pribadi Kepala Divisi.
     */
    public function create()
    {
        $user = auth()->user();
        $department = $user->department;
        $division = $user->divisionRelation;

        return view('kepala-divisi.my-logbooks.create', compact('user', 'department', 'division'));
    }

    /**
     * Menyimpan logbook pribadi baru Kepala Divisi.
     */
    public function store(Request $request)
    {
        $this->documentationService->assertNoRawUploadErrors($request);
        $this->documentationService->ensureLogbookSchemaReady();

        $validated = $request->validate([
            'date' => 'required|date',
            'activity' => 'required|string',
            'obstacle' => 'nullable|string',
            'documentation_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'documentation_images' => 'nullable|array|max:5',
            'documentation_images.*' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:10240',
            'documentation_images_data' => 'nullable|array|max:5',
            'documentation_images_data.*' => 'nullable|string',
            'documentation_link' => 'nullable|string|max:2048',
            'documentation_links' => 'nullable|array',
            'documentation_links.*' => 'nullable|string|max:2048',
            'next_plan' => 'nullable|string',
        ], $this->documentationService->validationMessages());

        try {
            // Upload dokumentasi foto & tautan dokumentasi
            $uploadedImages = $this->documentationService->storeUploadedImages($request);
            $normalizedLinks = $this->documentationService->normalizeAndValidateLinks($request);

            // Simpan logbook pribadi Kepala Divisi (tipe independent, tanpa progres tugas)
            Logbook::create([
                'user_id' => auth()->id(),
                'task_id' => null,
                'logbook_type' => 'independent',
                'date' => $validated['date'],
                'activity' => $validated['activity'],
                'obstacle' => $validated['obstacle'] ?? null,
                'documentation_image' => $uploadedImages[0] ?? null,
                'documentation_images' => count($uploadedImages) > 0 ? $uploadedImages : null,
                'documentation_link' => $normalizedLinks[0] ?? null,
                'documentation_links' => count($normalizedLinks) > 0 ? $normalizedLinks : null,
                'next_plan' => $validated['next_plan'] ?? null,
                'status' => 'pending',
                'progress' => null,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan logbook: ' . $e->getMessage());
        }

        return redirect()
            ->route('kepala_divisi.my_logbooks.index')
            ->with('success', 'Logbook pribadi berhasil disimpan dan diajukan untuk direview oleh Kepala Departemen.');
    }

    /**
     * Menampilkan detail logbook pribadi Kepala Divisi.
     */
    public function show($logbook)
    {
        $logbook = $this->resolveLogbook($logbook);
        $this->checkOwnership($logbook);

        $logbook->load(['user.department', 'user.divisionRelation', 'reviewer', 'comments.user']);

        return view('kepala-divisi.my-logbooks.show', compact('logbook'));
    }

    /**
     * Menampilkan form edit logbook pribadi Kepala Divisi.
     */
    public function edit($logbook)
    {
        $logbook = $this->resolveLogbook($logbook);
        $this->checkOwnership($logbook);

        if (in_array($logbook->status, ['approved', 'reviewed'], true)) {
            return redirect()
                ->route('kepala_divisi.my_logbooks.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat diubah.');
        }

        $user = auth()->user();
        $department = $user->department;
        $division = $user->divisionRelation;

        return view('kepala-divisi.my-logbooks.edit', compact('logbook', 'user', 'department', 'division'));
    }

    /**
     * Memperbarui logbook pribadi Kepala Divisi.
     */
    public function update(Request $request, $logbook)
    {
        $logbook = $this->resolveLogbook($logbook);
        $this->checkOwnership($logbook);

        if (in_array($logbook->status, ['approved', 'reviewed'], true)) {
            return redirect()
                ->route('kepala_divisi.my_logbooks.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat diubah.');
        }

        $this->documentationService->assertNoRawUploadErrors($request);
        $this->documentationService->ensureLogbookSchemaReady();

        $validated = $request->validate([
            'date' => 'required|date',
            'activity' => 'required|string',
            'obstacle' => 'nullable|string',
            'documentation_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'documentation_images' => 'nullable|array|max:5',
            'documentation_images.*' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:10240',
            'documentation_images_data' => 'nullable|array|max:5',
            'documentation_images_data.*' => 'nullable|string',
            'existing_documentation_images' => 'nullable|array',
            'existing_documentation_images.*' => 'nullable|string',
            'documentation_link' => 'nullable|string|max:2048',
            'documentation_links' => 'nullable|array',
            'documentation_links.*' => 'nullable|string|max:2048',
            'next_plan' => 'nullable|string',
        ], $this->documentationService->validationMessages());

        $currentImages = $logbook->documentation_images;

        if ($request->boolean('remove_documentation_image')) {
            $keptImages = [];
        } elseif ($request->boolean('existing_images_submitted')) {
            $submittedExisting = $request->input('existing_documentation_images', []);
            $submittedExisting = is_array($submittedExisting) ? $submittedExisting : [];
            $keptImages = array_values(array_intersect($currentImages, $submittedExisting));
        } elseif ($request->hasFile('documentation_images') || $request->hasFile('documentation_image') || !empty($request->input('documentation_images_data'))) {
            $keptImages = [];
        } else {
            $keptImages = $currentImages;
        }

        try {
            $newUploadedImages = $this->documentationService->storeUploadedImages($request);
            $allImages = array_values(array_merge($keptImages, $newUploadedImages));

            foreach ($currentImages as $oldImg) {
                if ($oldImg && !in_array($oldImg, $allImages, true)) {
                    Storage::disk('public')->delete($oldImg);
                }
            }

            // Normalisasi dan validasi link dokumentasi
            $normalizedLinks = $this->documentationService->normalizeAndValidateLinks($request);

            $logbook->update([
                'date' => $validated['date'],
                'activity' => $validated['activity'],
                'obstacle' => $validated['obstacle'] ?? null,
                'documentation_image' => $allImages[0] ?? null,
                'documentation_images' => count($allImages) > 0 ? $allImages : null,
                'documentation_link' => $normalizedLinks[0] ?? null,
                'documentation_links' => count($normalizedLinks) > 0 ? $normalizedLinks : null,
                'next_plan' => $validated['next_plan'] ?? null,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_note' => null,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui logbook: ' . $e->getMessage());
        }

        return redirect()
            ->route('kepala_divisi.my_logbooks.index')
            ->with('success', 'Logbook pribadi berhasil diperbarui dan diajukan ulang.');
    }

    /**
     * Menghapus logbook pribadi Kepala Divisi.
     */
    public function destroy($logbook)
    {
        $logbook = $this->resolveLogbook($logbook);
        $this->checkOwnership($logbook);

        if (in_array($logbook->status, ['approved', 'reviewed'], true)) {
            return redirect()
                ->route('kepala_divisi.my_logbooks.index')
                ->with('error', 'Logbook yang sudah disetujui tidak dapat dihapus.');
        }

        // Hapus file foto terkait jika ada
        foreach ($logbook->documentation_images as $img) {
            if ($img) {
                Storage::disk('public')->delete($img);
            }
        }

        $logbook->delete();

        return redirect()
            ->route('kepala_divisi.my_logbooks.index')
            ->with('success', 'Logbook pribadi berhasil dihapus.');
    }

    /**
     * Memastikan logbook adalah milik Kepala Divisi yang sedang login.
     */
    private function checkOwnership(Logbook $logbook): void
    {
        if (! $logbook->exists || (int) $logbook->user_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke logbook ini.');
        }
    }

    /**
     * Mengambil instance model Logbook baik dari binding maupun dari ID.
     */
    protected function resolveLogbook($logbook): Logbook
    {
        if ($logbook instanceof Logbook && $logbook->exists) {
            return $logbook;
        }

        $id = $logbook instanceof Logbook ? $logbook->id : $logbook;

        return Logbook::findOrFail($id);
    }

    /**
     * Normalisasi format link dokumentasi.
     */
    private function normalizeDocumentationLink(?string $link): ?string
    {
        if (blank($link)) {
            return null;
        }

        $link = trim($link);

        if (! preg_match('~^(?:f|ht)tps?://~i', $link)) {
            $link = 'https://' . $link;
        }

        return $link;
    }
}

