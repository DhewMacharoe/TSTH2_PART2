@php
    $hubUser = auth()->user();
    $currentPortal = $activePortal ?? 'pengunjung';
    $userRole = $hubUser?->role ?? '';

    $logbookTarget = match ($userRole) {
        'pimpinan'          => '/pimpinan/dashboard',
        'kepala_departemen' => '/kepala-departemen/dashboard',
        'kepala_divisi'     => '/kepala-divisi/dashboard',
        'admin'             => '/admin/dashboard',
        'pic_gudang', 'pic_lab', 'web_admin', 'admin_katalog' => '/profile/show',
        default             => '/dashboard',
    };

    $warehouseTarget = in_array($userRole, ['pic_gudang', 'pic_lab'], true)
        ? '/dasbor'
        : '/permintaan';

    $pengunjungTarget = in_array($userRole, ['web_admin', 'admin'], true)
        ? '/web-management/home'
        : '/';

    $katalogTarget = in_array($userRole, ['admin_katalog', 'web_admin', 'admin'], true)
        ? '/admin/plants'
        : '/collection';

    $portalItems = [
        [
            'key'    => 'pengunjung',
            'label'  => 'Portal Web Utama',
            'desc'   => in_array($userRole, ['web_admin', 'admin'], true) ? 'Beranda & Manajemen Web' : 'Beranda, Riset & Berita',
            'icon'   => 'public',
            'url'    => $currentPortal === 'pengunjung' ? url($pengunjungTarget) : route('sso.jump', ['portal' => 'pengunjung', 'target' => $pengunjungTarget]),
        ],
    ];

    if (!in_array($userRole, ['pic_gudang', 'pic_lab', 'admin_katalog'], true)) {
        $portalItems[] = [
            'key'    => 'logbook',
            'label'  => in_array($userRole, ['web_admin', 'admin'], true) ? 'Manajemen User & Logbook' : 'Logbook & Kinerja',
            'desc'   => in_array($userRole, ['web_admin', 'admin'], true) ? 'Kelola Akun & Struktur Tim' : 'Logbook, Tugas & Target Kerja',
            'icon'   => in_array($userRole, ['web_admin', 'admin'], true) ? 'manage_accounts' : 'assignment',
            'url'    => $currentPortal === 'logbook' ? url($userRole === 'web_admin' ? '/admin/users' : $logbookTarget) : route('sso.jump', ['portal' => 'logbook', 'target' => $userRole === 'web_admin' ? '/admin/users' : $logbookTarget]),
        ];
    }

    if (!in_array($userRole, ['web_admin', 'admin', 'admin_katalog'], true)) {
        $portalItems[] = [
            'key'    => 'warehouse',
            'label'  => 'Warehouse & Lab',
            'desc'   => in_array($userRole, ['pic_gudang', 'pic_lab'], true) ? 'Kelola Stok & Approval' : 'Stok & Permintaan Barang',
            'icon'   => 'inventory_2',
            'url'    => $currentPortal === 'warehouse' ? url($warehouseTarget) : route('sso.jump', ['portal' => 'warehouse', 'target' => $warehouseTarget]),
        ];
    }

    $portalItems[] = [
        'key'    => 'katalog',
        'label'  => 'Katalog Flora',
        'desc'   => in_array($userRole, ['admin_katalog', 'web_admin', 'admin'], true) ? 'Kelola Koleksi Flora' : 'Koleksi Tanaman TSTH2',
        'icon'   => 'potted_plant',
        'url'    => route('sso.jump', ['portal' => 'katalog', 'target' => $katalogTarget]),
    ];
@endphp

<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <button @click="open = !open" type="button"
        class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl border border-gray-200 bg-gray-50 hover:bg-emerald-50 hover:border-emerald-200 text-gray-700 hover:text-emerald-900 transition-colors text-xs font-bold">
        <span class="material-symbols-rounded text-emerald-700" style="font-size:18px;">apps</span>
        <span class="hidden md:inline">TSTH2 Hub</span>
        <span class="material-symbols-rounded text-gray-400 hidden sm:inline" style="font-size:16px;">expand_more</span>
    </button>

    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50" style="display:none;">
        <div class="px-4 py-2 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-extrabold text-gray-900">Ekosistem TSTH2 Hub</p>
                <p class="text-[11px] text-gray-400">Satu akun terpadu lintas portal</p>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">SSO Aktif</span>
        </div>

        <div class="p-1.5 space-y-1">
            @foreach($portalItems as $item)
                @php $isActive = $item['key'] === $currentPortal; @endphp
                <a href="{{ $item['url'] }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition-colors {{ $isActive ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : 'hover:bg-gray-50 text-gray-700' }}">
                    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $isActive ? 'bg-emerald-700 text-white' : 'bg-gray-100 text-gray-600' }}">
                        <span class="material-symbols-rounded" style="font-size:18px;">{{ $item['icon'] }}</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold truncate">{{ $item['label'] }}</span>
                            @if($isActive)
                                <span class="text-[10px] font-bold text-emerald-700">Aktif</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-gray-500 truncate">{{ $item['desc'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        @if($hubUser)
            <div class="border-t border-gray-100 mt-1 pt-1.5 px-2">
                <a href="{{ $currentPortal === 'logbook' ? route('profile.edit') : route('sso.jump', ['portal' => 'logbook', 'target' => '/profile/edit']) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-emerald-800 hover:bg-emerald-50 transition-colors">
                    <span class="material-symbols-rounded" style="font-size:16px;">account_circle</span>
                    <span>Profil &amp; Foto Akun Terpusat</span>
                </a>
            </div>
        @endif
    </div>
</div>
