<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Logbook Karyawan - TSTH2 Hub')); ?></title>
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo e(asset('assets/favicon.png')); ?>?v=2">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=2">
    <link rel="apple-touch-icon" href="<?php echo e(asset('assets/favicon.png')); ?>?v=2">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800|inter:400,500,600,700" rel="stylesheet" />
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
        
        /* Sidebar layout styling */
        aside#sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 50;
            width: 18rem !important; /* 288px */
            background: linear-gradient(180deg, #054439 0%, #02231d 100%) !important;
            color: #ffffff !important;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease-in-out;
            -webkit-overflow-scrolling: touch;
        }

        .main-wrapper {
            transition: margin-left 0.3s ease-in-out;
            min-width: 0;
            flex: 1 1 0%;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            aside#sidebar {
                transform: translateX(0) !important;
            }
            .main-wrapper {
                margin-left: 18rem !important;
            }
        }

        @media (max-width: 1023px) {
            aside#sidebar {
                transform: translateX(-100%);
            }
            aside#sidebar.mobile-open {
                transform: translateX(0) !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(2px);
        }
        .sidebar-link.active {
            background-color: #c09e5c !important;
            color: #ffffff !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            font-weight: 700;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.4); }
        .material-symbols-rounded { font-size: 22px; font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; flex-shrink: 0; }
    </style>
    <?php echo $__env->make('partials.responsive-scale', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="text-gray-800 antialiased min-h-screen flex bg-gray-50 overflow-x-hidden">
    <!-- Mobile Backdrop Overlay -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-black/60 z-40 lg:hidden hidden backdrop-blur-sm transition-opacity"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="text-white flex flex-col shadow-2xl">
        <!-- Logo Area & Close Button -->
        <div class="h-20 sm:h-24 flex items-center justify-between px-6 border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center overflow-hidden rounded-xl bg-white/10 p-1">
                    <img src="<?php echo e(asset('assets/logo.png')); ?>" alt="Logo" class="h-full w-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-white leading-tight">TSTH2 <span class="text-[#c09e5c]">Hub</span></h1>
                    <p class="text-[10px] text-white/60 font-semibold uppercase tracking-wider">
                        <?php if(Auth::user()->role === 'pimpinan'): ?>
                            Pimpinan / Direktur
                        <?php elseif(Auth::user()->role === 'kepala_departemen'): ?>
                            Kepala Departemen
                        <?php elseif(Auth::user()->role === 'kepala_divisi'): ?>
                            Kepala Divisi
                        <?php elseif(in_array(Auth::user()->role, ['employee', 'karyawan', 'agronom'])): ?>
                            Karyawan Operasional
                        <?php elseif(in_array(Auth::user()->role, ['admin', 'web_admin'])): ?>
                            Administrator
                        <?php elseif(in_array(Auth::user()->role, ['pic_gudang', 'pic_lab'])): ?>
                            Warehouse Team
                        <?php else: ?>
                            Portal TSTH2
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <button id="closeSidebarBtn" class="lg:hidden p-2 text-white/70 hover:text-white rounded-lg hover:bg-white/10 transition-colors" aria-label="Tutup Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <?php
            $urlGudang = rtrim(config('app.url_gudang', env('URL_GUDANG', 'http://localhost:8002')), '/');
            $urlPengunjung = rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/');
            $pendingPermintaan = \App\Services\UnifiedNotificationService::getWarehousePendingBadgeCount(Auth::user());
        ?>

        <!-- Navigation Links (Logbook Prioritas Utama untuk Pimpinan & Karyawan) -->
        <nav class="flex-1 px-4 py-6 space-y-3 overflow-y-auto custom-scrollbar">
            <?php if(Auth::user()->role === 'pimpinan'): ?>
                
                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-2">Menu Utama</p>
                <a href="<?php echo e(route('pimpinan.dashboard', ['section' => 'dashboard'])); ?>" class="sidebar-link <?php echo e(request()->routeIs('pimpinan.dashboard') && request('section', 'dashboard') === 'dashboard' ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard Pimpinan</span>
                </a>
                <a href="<?php echo e(route('pimpinan.dashboard', ['section' => 'monitoring'])); ?>" class="sidebar-link <?php echo e(request()->routeIs('pimpinan.dashboard') && request('section') === 'monitoring' ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">monitoring</span>
                    <span>Monitoring Kinerja</span>
                </a>
                <a href="<?php echo e(route('pimpinan.employees.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('pimpinan.employees*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">group</span>
                    <span>Data Karyawan</span>
                </a>

                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1 mt-6">Gudang & Inventaris</p>
                <a href="<?php echo e($urlGudang); ?>/permintaan" class="sidebar-link justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded">shopping_cart</span>
                        <span>Permintaan Barang</span>
                    </div>
                    <?php if($pendingPermintaan > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse"><?php echo e($pendingPermintaan); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e($urlGudang); ?>/gudang" class="sidebar-link">
                    <span class="material-symbols-rounded">inventory_2</span>
                    <span>Data Barang</span>
                </a>

            <?php elseif(Auth::user()->role === 'kepala_departemen'): ?>
                
                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-2">Menu Utama</p>
                <a href="<?php echo e(route('kepala_departemen.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_departemen.dashboard') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('kepala_departemen.projects.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_departemen.projects*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">folder_special</span>
                    <span>Manajemen Project</span>
                </a>
                <a href="<?php echo e(route('kepala_departemen.targets.index')); ?>"
                class="sidebar-link <?php echo e(request()->routeIs('kepala_departemen.targets*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">flag</span>
                    <span>Target & Sasaran</span>
                </a>
                <a href="<?php echo e(route('kepala_departemen.logbooks.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_departemen.logbooks*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">rate_review</span>
                    <span>Review Logbook</span>
                </a>

                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1 mt-6">Gudang & Inventaris</p>
                <a href="<?php echo e($urlGudang); ?>/permintaan" class="sidebar-link justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded">shopping_cart</span>
                        <span>Permintaan Barang</span>
                    </div>
                    <?php if($pendingPermintaan > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse"><?php echo e($pendingPermintaan); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e($urlGudang); ?>/gudang" class="sidebar-link">
                    <span class="material-symbols-rounded">inventory_2</span>
                    <span>Data Barang</span>
                </a>

            <?php elseif(Auth::user()->role === 'kepala_divisi'): ?>
                
                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-2">Menu Utama</p>
                <a href="<?php echo e(route('kepala_divisi.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_divisi.dashboard') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('kepala_divisi.my_logbooks.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_divisi.my_logbooks.index') || request()->routeIs('kepala_divisi.my_logbooks.show') || request()->routeIs('kepala_divisi.my_logbooks.edit') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">assignment</span>
                    <span>Logbook Saya</span>
                </a>
                <a href="<?php echo e(route('kepala_divisi.tasks.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_divisi.tasks*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">task_alt</span>
                    <span>Pekerjaan & Tugas</span>
                </a>
                <a href="<?php echo e(route('kepala_divisi.logbooks.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('kepala_divisi.logbooks*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">rate_review</span>
                    <span>Review Logbook</span>
                </a>

                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1 mt-6">Gudang & Inventaris</p>
                <a href="<?php echo e($urlGudang); ?>/permintaan" class="sidebar-link justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded">shopping_cart</span>
                        <span>Permintaan Barang</span>
                    </div>
                    <?php if($pendingPermintaan > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse"><?php echo e($pendingPermintaan); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e($urlGudang); ?>/gudang" class="sidebar-link">
                    <span class="material-symbols-rounded">inventory_2</span>
                    <span>Data Barang</span>
                </a>

            <?php elseif(in_array(Auth::user()->role, ['employee', 'karyawan', 'agronom'])): ?>
                
                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-2">Menu Utama</p>
                <a href="<?php echo e(route('employee.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('employee.dashboard') || request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('employee.logbooks.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('employee.logbooks.index') || request()->routeIs('employee.logbooks.show') || request()->routeIs('employee.logbooks.edit') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">assignment</span>
                    <span>Logbook Saya</span>
                </a>

                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1 mt-6">Gudang & Inventaris</p>
                <a href="<?php echo e($urlGudang); ?>/permintaan" class="sidebar-link justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded">shopping_cart</span>
                        <span>Permintaan Barang</span>
                    </div>
                    <?php if($pendingPermintaan > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse"><?php echo e($pendingPermintaan); ?></span>
                    <?php endif; ?>
                </a>

            <?php elseif(in_array(Auth::user()->role, ['admin', 'web_admin'])): ?>
                
                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1">Manajemen Logbook</p>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">group</span>
                    <span>Manajemen User</span>
                </a>
                <a href="<?php echo e(route('admin.departments.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.departments*') ? 'active' : ''); ?>">
                    <span class="material-symbols-rounded">corporate_fare</span>
                    <span>Departemen & Divisi</span>
                </a>
                <p class="px-4 text-[11px] font-bold text-white/40 uppercase tracking-wider mb-1 mt-6">Sistem Lain</p>
                <a href="<?php echo e(route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home'])); ?>" target="_blank" class="sidebar-link justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-rounded">web</span>
                        <span>Manajemen Web</span>
                    </div>
                    <span class="text-[9px] bg-white/10 text-white/60 px-1.5 py-0.5 rounded font-mono">↗</span>
                </a>

            <?php elseif(in_array(Auth::user()->role, ['pic_gudang', 'pic_lab'])): ?>
                
                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-2">Warehouse & Inventaris</p>
                <a href="<?php echo e($urlGudang); ?>/dasbor" class="sidebar-link">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard Gudang</span>
                </a>
                <a href="<?php echo e($urlGudang); ?>/gudang" class="sidebar-link">
                    <span class="material-symbols-rounded">inventory_2</span>
                    <span>Data Barang</span>
                </a>
                <a href="<?php echo e($urlGudang); ?>/permintaan" class="sidebar-link justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-rounded">shopping_cart</span>
                        <span>Permintaan Barang</span>
                    </div>
                    <?php if($pendingPermintaan > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse"><?php echo e($pendingPermintaan); ?></span>
                    <?php endif; ?>
                </a>

                <p class="px-4 text-xs font-bold text-white/40 uppercase tracking-widest mb-1 mt-6">Logbook Karyawan</p>
                <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link active">
                    <span class="material-symbols-rounded">assignment</span>
                    <span>Logbook Saya</span>
                </a>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar (Identik dengan TSTH2 Hub) -->
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-4 lg:px-8 z-40 sticky top-0 border-b border-gray-100 shrink-0">
            <div class="flex items-center gap-4">
                <button id="mobileMenuBtn" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="hidden md:block">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">TSTH2 Hub</span>
                    <h2 class="text-lg font-bold text-gray-800 leading-tight">
                        <?php if(Auth::user()->role === 'pimpinan'): ?>
                            Monitoring Kinerja & Logbook
                        <?php elseif(Auth::user()->role === 'kepala_departemen'): ?>
                            Departemen & Project
                        <?php elseif(Auth::user()->role === 'kepala_divisi'): ?>
                            Divisi & Pekerjaan
                        <?php elseif(in_array(Auth::user()->role, ['admin', 'web_admin'])): ?>
                            Manajemen Sistem
                        <?php else: ?>
                            Logbook Karyawan
                        <?php endif; ?>
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                
                <?php echo $__env->make('partials.notification-dropdown', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                
                <?php
                    $topbarPhotoUrl = Auth::user()->profile_photo_url;
                ?>
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center gap-2 px-2 sm:px-3 py-1.5 rounded-xl hover:bg-gray-100 transition-colors group">
                        <?php if($topbarPhotoUrl): ?>
                            <img
                                src="<?php echo e($topbarPhotoUrl); ?>"
                                alt="<?php echo e(Auth::user()->display_name); ?>"
                                class="w-8 h-8 rounded-full object-cover shadow-sm shrink-0 border border-gray-200"
                                style="width: 2rem; height: 2rem; border-radius: 9999px; object-fit: cover;"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="w-8 h-8 rounded-full items-center justify-center text-white font-bold text-sm shadow-sm shrink-0" style="display: none; background: linear-gradient(135deg, #054439 0%, #02231d 100%);">
                                <?php echo e(Auth::user()->display_initial); ?>

                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm shrink-0" style="background: linear-gradient(135deg, #054439 0%, #02231d 100%);">
                                <?php echo e(Auth::user()->display_initial); ?>

                            </div>
                        <?php endif; ?>
                        <div class="hidden sm:block text-left">
                            <div class="text-sm font-bold text-gray-800 leading-none"><?php echo e(Auth::user()->display_name); ?></div>
                            <div class="text-[10px] text-gray-500 uppercase tracking-wide font-semibold leading-none mt-0.5"><?php echo e(str_replace('_', ' ', Auth::user()->role)); ?></div>
                        </div>
                        <span class="material-symbols-rounded text-gray-400 hidden sm:inline" style="font-size:16px;">expand_more</span>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50" style="display:none;">
                        <div class="px-4 py-2.5 border-b border-gray-100">
                            <div class="font-bold text-sm text-gray-900 truncate"><?php echo e(Auth::user()->display_name); ?></div>
                            <div class="text-[11px] text-gray-500 uppercase tracking-wide mt-0.5"><?php echo e(str_replace('_', ' ', Auth::user()->role)); ?></div>
                        </div>
                        <a href="<?php echo e(route('profile.show')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <span class="material-symbols-rounded" style="font-size:17px;">manage_accounts</span>
                            <span>Profil Saya</span>
                        </a>
                        <div class="border-t border-gray-100 mt-1 pt-1">
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <span class="material-symbols-rounded" style="font-size:17px;">logout</span>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <?php if(isset($header)): ?>
            <div class="bg-white border-b border-gray-100 py-4 px-4 lg:px-8">
                <?php echo e($header); ?>

            </div>
        <?php endif; ?>

        <!-- Page Content -->
        <main class="flex-1 min-w-0">
            <?php echo e($slot); ?>

        </main>

        <!-- Footer -->
        <footer class="py-6 text-center text-sm text-gray-500 font-medium hidden lg:block border-t border-gray-100 bg-white mt-auto">
            &copy; <?php echo e(date('Y')); ?> TSTH2 Hub. All rights reserved.
        </footer>
    </div>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobileMenuBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (!sidebar) return;
                sidebar.classList.add('mobile-open');
                if (backdrop) backdrop.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                if (!sidebar) return;
                sidebar.classList.remove('mobile-open');
                if (backdrop) backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (btn) btn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });

        // Batas sesi idle 1 jam (sinkron dengan middleware server, polling bg=1 tidak memperpanjang sesi)
        (function() {
            const IDLE_LIMIT_MS = 60 * 60 * 1000;
            let lastUserActivityAt = Date.now();
            const markActive = () => { lastUserActivityAt = Date.now(); };
            ['mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(evt => {
                document.addEventListener(evt, markActive, { passive: true });
            });
            const checkSessionState = async () => {
                try {
                    const res = await fetch('/csrf-token?bg=1', {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-Background-Poll': '1'
                        }
                    });
                    if (res.status === 401) {
                        let data = null;
                        try { data = await res.json(); } catch (e) {}
                        window.location.href = (data && data.redirect) ? data.redirect : '/login';
                        return;
                    }
                    if (res.ok) {
                        const data = await res.json();
                        if (data && data.token) {
                            const meta = document.querySelector('meta[name="csrf-token"]');
                            if (meta) meta.setAttribute('content', data.token);
                            document.querySelectorAll('input[name="_token"]').forEach(el => { el.value = data.token; });
                        }
                    }
                } catch (e) {}
            };
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    checkSessionState();
                }
            });
            setInterval(() => {
                if (Date.now() - lastUserActivityAt >= IDLE_LIMIT_MS) {
                    checkSessionState();
                }
            }, 60000);
        })();
    </script>
    <script>
        window.acquireRealDeviceCameraStream = async function (preferredFacing) {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Camera API unavailable');
            }

            const isVirtualCam = function (label) {
                return /\bobs\b|obs[\s_-]*(virtual|camera|video)|virtual[\s_-]*(camera|video|cam)|manycam|snap[\s_-]*camera|xsplit|youcam/i.test(label || '');
            };

            const pickRealCamera = function (devices, facing) {
                const videoInputs = (devices || []).filter(function (d) {
                    return d.kind === 'videoinput' && d.deviceId && !isVirtualCam(d.label);
                });
                if (!videoInputs.length) {
                    return null;
                }
                if (facing === 'environment') {
                    return videoInputs.find(function (d) {
                        return /back|rear|environment/i.test(d.label || '');
                    }) || videoInputs[0];
                }
                return videoInputs.find(function (d) {
                    return /front|user|integrated|webcam|facetime|hd|usb|camera/i.test(d.label || '') && !/back|rear/i.test(d.label || '');
                }) || videoInputs[0];
            };

            if (navigator.mediaDevices.enumerateDevices) {
                try {
                    const initialDevices = await navigator.mediaDevices.enumerateDevices();
                    const hasLabels = initialDevices.some(function (d) {
                        return d.kind === 'videoinput' && d.label;
                    });
                    if (hasLabels) {
                        const chosen = pickRealCamera(initialDevices, preferredFacing);
                        if (chosen) {
                            return await navigator.mediaDevices.getUserMedia({
                                video: { deviceId: { exact: chosen.deviceId } },
                                audio: false
                            });
                        }
                    }
                } catch (err) {}
            }

            let stream = await navigator.mediaDevices.getUserMedia({
                video: preferredFacing ? { facingMode: preferredFacing } : true,
                audio: false
            });

            if (!navigator.mediaDevices.enumerateDevices) {
                return stream;
            }

            try {
                const track = stream.getVideoTracks()[0];
                const activeLabel = track ? track.label : '';
                const activeDeviceId = track && track.getSettings ? track.getSettings().deviceId : null;
                const devices = await navigator.mediaDevices.enumerateDevices();
                const chosen = pickRealCamera(devices, preferredFacing);

                if (chosen && isVirtualCam(activeLabel) && (!activeDeviceId || chosen.deviceId !== activeDeviceId)) {
                    stream.getTracks().forEach(function (t) { t.stop(); });
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { deviceId: { exact: chosen.deviceId } },
                        audio: false
                    });
                }
            } catch (err) {}

            return stream;
        };
    </script>
</body>
</html><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/layouts/app.blade.php ENDPATH**/ ?>