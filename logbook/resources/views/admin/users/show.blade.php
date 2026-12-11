@php
    $photoUrl = null;
    if ($user->profile_photo) {
        $photoUrl = file_exists(public_path('storage/' . $user->profile_photo))
            ? asset('storage/' . $user->profile_photo)
            : route('storage.public', ['path' => $user->profile_photo]);
    }

    $roleLabel = match ($user->role) {
        'employee', 'karyawan' => 'Karyawan',
        'kepala_divisi' => 'Kepala Divisi',
        'kepala_departemen' => 'Kepala Departemen',
        'pimpinan' => 'Pimpinan',
        'admin', 'web_admin' => 'Administrator',
        'pic_gudang' => 'PIC Warehouse (GA)',
        'pic_lab' => 'PIC Warehouse (RdI)',
        default => ucfirst(str_replace('_', ' ', $user->role ?? 'Pengguna')),
    };

    $formatDateSafe = function ($attr) use ($user) {
        $raw = $user->getRawOriginal($attr) ?? ($user->getAttributes()[$attr] ?? null);
        if (empty($raw)) {
            return null;
        }
        $str = trim((string) $raw);
        if ($str === '' || str_starts_with($str, '0000-00-00')) {
            return null;
        }
        try {
            $dt = \Illuminate\Support\Carbon::parse($raw);
            return $dt->year >= 1900 ? $dt->format('d-m-Y') : null;
        } catch (\Throwable $e) {
            return null;
        }
    };

    $emailValue = $user->email ?: ($user->credential?->email ?? null);
    $usernameValue = $user->username ?: ($user->credential?->username ?? null);
    $alamatValue = $user->asal ?: ($user->getAttributes()['alamat'] ?? null);
    $deptName = $user->department?->name;
    $rawDivision = $user->getRawOriginal('division') ?? ($user->getAttributes()['division'] ?? null);
    $divName = $user->divisionRelation?->name ?? ($user->divisi ?: ($rawDivision ?: null));
    $birthDateFormatted = $formatDateSafe('birth_date');
    $joinDateFormatted = $formatDateSafe('join_date');

    $profileFields = [
        ['label' => 'Nama Lengkap', 'value' => $user->name ?: null],
        ['label' => 'Alamat Email', 'value' => $emailValue ?: null],
        ['label' => 'Nomor Telepon', 'value' => $user->phone ?: null],
        ['label' => 'Tanggal Lahir', 'value' => $birthDateFormatted],
        ['label' => 'Alamat', 'value' => $alamatValue ?: null],
        ['label' => 'Departemen', 'value' => $deptName ?: null],
        ['label' => 'Divisi', 'value' => $divName ?: null],
    ];

    $filledCount = collect($profileFields)->filter(fn ($item) => !empty($item['value']))->count();
    $totalCount = count($profileFields);
    $isComplete = $filledCount === $totalCount;
@endphp

<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Detail Profil Karyawan</h1>
                    <p class="text-sm text-gray-500 mt-0.5">
                        Informasi kelengkapan data profil pengguna ({{ $filledCount }} dari {{ $totalCount }} data utama terisi).
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-xl transition shadow-xs">
                        <span class="material-symbols-rounded" style="font-size:18px;">arrow_back</span>
                        <span>Kembali</span>
                    </a>

                    <a href="{{ route('admin.users.edit', $user) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 text-white text-sm font-semibold rounded-xl transition shadow-sm"
                       style="background-color:#047857;color:#ffffff;">
                        <span class="material-symbols-rounded" style="font-size:18px;">edit</span>
                        <span>Edit User</span>
                    </a>
                </div>
            </div>

            {{-- Card Utama --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                {{-- Banner Identitas --}}
                <div class="px-6 py-6 text-white" style="background: linear-gradient(135deg, #054439 0%, #0a6353 55%, #02231d 100%);">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="w-20 h-20 rounded-full overflow-hidden bg-white/15 border-4 border-white/25 shrink-0 flex items-center justify-center">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span class="text-2xl font-bold text-white items-center justify-center w-full h-full" style="display:none;">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </span>
                            @else
                                <span class="text-2xl font-bold text-white">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl font-bold text-white truncate">{{ $user->name ?: '-' }}</h2>
                                @if($isComplete)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-400/20 text-emerald-100 border border-emerald-300/30">
                                        Profil Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-400/20 text-amber-100 border border-amber-300/30">
                                        Belum Lengkap ({{ $filledCount }}/{{ $totalCount }})
                                    </span>
                                @endif
                            </div>

                            @if($usernameValue)
                                <p class="text-sm text-emerald-100/85 mt-0.5">{{ $usernameValue }}</p>
                            @endif

                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/15 text-white text-xs font-medium">
                                    {{ $roleLabel }}
                                </span>
                                @if($user->employee_code)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-black/20 border border-white/10 text-emerald-100 text-xs font-mono">
                                        {{ $user->employee_code }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detail Informasi Profil --}}
                <div class="p-6 sm:p-8">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Informasi Profil Karyawan</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($profileFields as $field)
                            <div class="rounded-xl border {{ $field['value'] ? 'border-gray-200 bg-gray-50/60' : 'border-amber-200 bg-amber-50/40' }} px-4 py-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-medium text-gray-500">{{ $field['label'] }}</p>
                                    @if(!$field['value'])
                                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">
                                            Belum diisi
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm font-semibold mt-1 break-words {{ $field['value'] ? 'text-gray-800' : 'text-gray-400 italic' }}">
                                    {{ $field['value'] ?? 'Belum diisi' }}
                                </p>
                            </div>
                        @endforeach

                        <div class="rounded-xl border {{ $joinDateFormatted ? 'border-gray-200 bg-gray-50/60' : 'border-amber-200 bg-amber-50/40' }} px-4 py-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-medium text-gray-500">Tanggal Masuk</p>
                                @if(!$joinDateFormatted)
                                    <span class="text-[11px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">
                                        Belum diisi
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm font-semibold mt-1 {{ $joinDateFormatted ? 'text-gray-800' : 'text-gray-400 italic' }}">
                                {{ $joinDateFormatted ?? 'Belum diisi' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
