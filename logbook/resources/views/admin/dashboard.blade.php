<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Dashboard Administrator</h2>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Ringkasan master data pengguna, departemen, divisi, dan status akun sistem TSTH2 Hub.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">
        <!-- Top Header Banner (Senada dengan TSTH2 Hub di Portal Pengunjung) -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 p-6 sm:p-8 rounded-3xl text-white shadow-xl relative overflow-hidden" style="background: linear-gradient(135deg, #054439 0%, #032b24 50%, #02231d 100%);">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border mb-3" style="background: rgba(192, 158, 92, 0.2); color: #c09e5c; border-color: rgba(192, 158, 92, 0.3);">
                    <span class="material-symbols-rounded text-sm">admin_panel_settings</span> Manajemen Master Data & SDM
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-['Outfit']">Pusat Kendali Pengguna & Divisi</h1>
                <p class="text-white/70 text-sm mt-1 max-w-xl">Kelola seluruh kredensial akun karyawan, struktur organisasi divisi kerja, dan verifikasi pendaftaran akun baru.</p>
            </div>
            <div class="relative z-10 shrink-0 flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all hover:scale-105 shadow-md" style="background: #c09e5c;">
                    <span class="material-symbols-rounded text-sm">person_add</span> Tambah Pengguna
                </a>
                <a href="{{ route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']) }}" target="_blank" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 px-4 py-2.5 rounded-xl text-xs font-bold backdrop-blur-sm transition-all hover:scale-105 shadow-sm">
                    <span class="material-symbols-rounded text-sm">open_in_new</span> Portal Web
                </a>
            </div>
        </div>

        <!-- Grid Statistik Master Data -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- TOTAL USER --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #ecfdf5; color: #047857;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">group</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">Semua Akun</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Pengguna Terdaftar</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalUsers }}</h3>
                    <span class="text-xs text-gray-500 font-medium">akun</span>
                </div>
            </div>

            {{-- TOTAL KARYAWAN --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #eff6ff; color: #1d4ed8;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">badge</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">Operasional</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Karyawan / Pegawai</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalEmployees }}</h3>
                    <span class="text-xs text-gray-500 font-medium">orang</span>
                </div>
            </div>

            {{-- KEPALA DEPARTEMEN --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #fffbeb; color: #b45309;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">supervisor_account</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Manajerial</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Kepala Departemen</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalDepartmentHeads }}</h3>
                    <span class="text-xs text-gray-500 font-medium">pejabat</span>
                </div>
            </div>

            {{-- KEPALA DIVISI --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #f5f3ff; color: #6d28d9;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">manage_accounts</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-purple-50 text-purple-700">Supervisor</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Kepala Divisi</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalDivisionHeads }}</h3>
                    <span class="text-xs text-gray-500 font-medium">pejabat</span>
                </div>
            </div>

            {{-- TOTAL DEPARTEMEN --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #f0fdfa; color: #0f766e;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">corporate_fare</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-teal-50 text-teal-700">Struktur</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Departemen Terdaftar</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalDepartments }}</h3>
                    <span class="text-xs text-gray-500 font-medium">departemen</span>
                </div>
            </div>

            {{-- TOTAL DIVISI --}}
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner" style="background: #fdf2f8; color: #be185d;">
                        <span class="material-symbols-rounded text-2xl group-hover:scale-110 transition-transform">lan</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-pink-50 text-pink-700">Sub-Struktur</span>
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Divisi Operasional</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-extrabold text-gray-900 font-['Outfit']">{{ $totalDivisions }}</h3>
                    <span class="text-xs text-gray-500 font-medium">divisi</span>
                </div>
            </div>
        </div>

        <!-- Menu Manajemen Cepat -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between border-b border-gray-100 pb-5 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-inner" style="background: #ecfdf5; color: #047857;">
                        <span class="material-symbols-rounded text-xl">bolt</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Akses Cepat Pengelolaan</h2>
                        <p class="text-xs text-gray-500">Pintasan langsung ke menu manajemen utama untuk efisiensi pengelolaan sistem.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Kelola Pengguna --}}
                <a href="{{ route('admin.users.index') }}" class="group flex items-start gap-4 p-4 rounded-2xl border border-gray-100 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:scale-105" style="background: linear-gradient(135deg, #054439 0%, #02231d 100%); color: #ffffff;">
                        <span class="material-symbols-rounded text-xl">manage_accounts</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-gray-900 group-hover:text-emerald-800 transition-colors">Kelola Pengguna</h4>
                            <span class="material-symbols-rounded text-xs text-gray-400 group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Lihat daftar, verifikasi akun baru, reset password, dan kelola hak akses role pengguna.</p>
                    </div>
                </a>

                {{-- Departemen & Divisi --}}
                <a href="{{ route('admin.departments.index') }}" class="group flex items-start gap-4 p-4 rounded-2xl border border-gray-100 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:scale-105" style="background: linear-gradient(135deg, #054439 0%, #02231d 100%); color: #ffffff;">
                        <span class="material-symbols-rounded text-xl">corporate_fare</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-gray-900 group-hover:text-emerald-800 transition-colors">Departemen & Divisi</h4>
                            <span class="material-symbols-rounded text-xs text-gray-400 group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Atur nama departemen kerja dan pembagian divisi operasional di seluruh TSTH2.</p>
                    </div>
                </a>

                {{-- Registrasi Akun Baru --}}
                <a href="{{ route('admin.users.create') }}" class="group flex items-start gap-4 p-4 rounded-2xl border border-gray-100 hover:border-amber-300 hover:bg-amber-50/30 transition-all">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:scale-105" style="background: #c09e5c; color: #ffffff;">
                        <span class="material-symbols-rounded text-xl">person_add</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-gray-900 group-hover:text-amber-800 transition-colors">Registrasi Akun Baru</h4>
                            <span class="material-symbols-rounded text-xs text-gray-400 group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Buat akun karyawan, PIC gudang, agronom, atau pimpinan secara manual dengan role terverifikasi.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
