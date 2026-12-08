<?php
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

    $dashboardUrl = match ($user->role) {
        'pimpinan' => route('pimpinan.dashboard'),
        'kepala_departemen' => route('kepala_departemen.dashboard'),
        'kepala_divisi' => route('kepala_divisi.dashboard'),
        'admin', 'web_admin' => route('admin.dashboard'),
        default => route('dashboard'),
    };
?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        [x-cloak] { display: none !important; }

        .tsth-profile-hero {
            position: relative;
            background: linear-gradient(135deg, #054439 0%, #0a6353 55%, #02231d 100%);
            overflow: hidden;
        }
        .tsth-profile-hero::before {
            content: '';
            position: absolute;
            top: -45%;
            right: -10%;
            width: 340px;
            height: 340px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }
        .tsth-profile-hero::after {
            content: '';
            position: absolute;
            bottom: -55%;
            left: -8%;
            width: 280px;
            height: 280px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .tsth-avatar-btn {
            position: relative;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .tsth-avatar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.35);
        }
        .tsth-avatar-overlay {
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .tsth-avatar-btn:hover .tsth-avatar-overlay {
            opacity: 1;
        }
        .tsth-info-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.9rem;
            padding: 0.95rem 1.15rem;
            transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tsth-info-tile:hover {
            background: #ffffff;
            border-color: #a7f3d0;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px -6px rgba(5, 68, 57, 0.12);
        }
        .tsth-btn-green {
            background-color: #047857 !important;
            color: #ffffff !important;
        }
        .tsth-btn-green:hover {
            background-color: #065f46 !important;
            color: #ffffff !important;
        }
    </style>

    <div
        x-data="{
            photoModalOpen: false,
            copiedField: null,
            copyValue(field, val) {
                if (!val || val === '-') return;
                navigator.clipboard?.writeText(val).then(() => {
                    this.copiedField = field;
                    setTimeout(() => {
                        if (this.copiedField === field) this.copiedField = null;
                    }, 1600);
                });
            }
        }"
        @keydown.escape.window="photoModalOpen = false"
        class="min-h-screen bg-gray-50 py-6 sm:py-8"
    >
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Profil Saya</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Informasi akun dan data pribadi Anda.</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="<?php echo e($dashboardUrl); ?>"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-xl transition shadow-xs">
                        <span class="material-symbols-rounded" style="font-size:18px;">arrow_back</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="<?php echo e(route('profile.edit')); ?>"
                       class="tsth-btn-green inline-flex items-center gap-1.5 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition shadow-sm">
                        <span class="material-symbols-rounded" style="font-size:18px;">edit</span>
                        <span>Edit Profil</span>
                    </a>
                </div>
            </div>

            
            <?php if(in_array(session('status'), ['profile-created', 'profile-updated'])): ?>
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-emerald-800 text-sm font-medium">
                        <span class="material-symbols-rounded text-emerald-600" style="font-size:20px;">check_circle</span>
                        <span>Profil berhasil disimpan.</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800">
                        <span class="material-symbols-rounded" style="font-size:18px;">close</span>
                    </button>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                
                <div class="tsth-profile-hero px-6 py-8 sm:px-8 text-white">
                    <div class="relative z-10 flex flex-col sm:flex-row items-center gap-5 sm:gap-6">
                        <button
                            type="button"
                            <?php if($photoUrl): ?> @click="photoModalOpen = true" <?php endif; ?>
                            class="tsth-avatar-btn w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden bg-white/10 border-4 border-white/25 flex items-center justify-center shrink-0 <?php echo e($photoUrl ? 'cursor-zoom-in' : 'cursor-default'); ?>"
                            title="<?php echo e($photoUrl ? 'Klik untuk memperbesar foto' : 'Belum ada foto profil'); ?>"
                        >
                            <?php if($photoUrl): ?>
                                <img src="<?php echo e($photoUrl); ?>" alt="Foto Profil" class="w-full h-full object-cover">
                                <span class="tsth-avatar-overlay absolute inset-0 bg-black/40 flex items-center justify-center text-white">
                                    <span class="material-symbols-rounded" style="font-size:24px;">zoom_in</span>
                                </span>
                            <?php else: ?>
                                <span class="text-3xl font-bold text-white/90">
                                    <?php echo e(strtoupper(substr($user->name ?? 'U', 0, 1))); ?>

                                </span>
                            <?php endif; ?>
                        </button>

                        <div class="text-center sm:text-left min-w-0 flex-1">
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight truncate">
                                <?php echo e($user->name); ?>

                            </h2>

                            <?php
                                $profileUsername = $user->username ?: $user->credential?->username;
                            ?>
                            <?php if($profileUsername): ?>
                                <p class="mt-1 text-sm text-emerald-100/90 truncate">
                                    <?php echo e($profileUsername); ?>

                                </p>
                            <?php endif; ?>

                            <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-white text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                                    <?php echo e($roleLabel); ?>

                                </span>

                                <?php if($user->divisionRelation?->name || $user->divisi): ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-black/20 border border-white/10 text-emerald-100 text-xs font-medium">
                                        <?php echo e($user->divisionRelation?->name ?? $user->divisi); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="p-6 sm:p-8">
                    <div class="mb-5">
                        <h3 class="text-base font-bold text-gray-800">Informasi Pribadi</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Nama Lengkap</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1"><?php echo e($user->name ?: '-'); ?></p>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Alamat Email</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1 break-all"><?php echo e($user->email ?: '-'); ?></p>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Nomor Telepon</p>
                            <?php if($user->phone): ?>
                                <div class="flex items-center justify-between gap-2 mt-1">
                                    <span class="text-sm font-semibold text-gray-800"><?php echo e($user->phone); ?></span>
                                    <button type="button" @click="copyValue('phone', <?php echo \Illuminate\Support\Js::from($user->phone)->toHtml() ?>)" class="text-gray-400 hover:text-emerald-700 transition text-xs" title="Salin nomor telepon">
                                        <span x-text="copiedField === 'phone' ? 'Tersalin' : 'Salin'"></span>
                                    </button>
                                </div>
                            <?php else: ?>
                                <p class="text-sm font-semibold text-gray-400 mt-1">-</p>
                            <?php endif; ?>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Tanggal Lahir</p>
                            <p class="text-sm font-semibold <?php echo e($user->birth_date ? 'text-gray-800' : 'text-gray-400'); ?> mt-1">
                                <?php echo e($user->birth_date ? \Illuminate\Support\Carbon::parse($user->birth_date)->format('d-m-Y') : '-'); ?>

                            </p>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Alamat / Asal</p>
                            <p class="text-sm font-semibold <?php echo e($user->asal ? 'text-gray-800' : 'text-gray-400'); ?> mt-1">
                                <?php echo e($user->asal ?: '-'); ?>

                            </p>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Departemen</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1"><?php echo e($user->department?->name ?? '-'); ?></p>
                        </div>

                        <div class="tsth-info-tile">
                            <p class="text-xs font-medium text-gray-500">Divisi</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1"><?php echo e($user->divisionRelation?->name ?? ($user->divisi ?: '-')); ?></p>
                        </div>

                        <?php if($user->employee_code): ?>
                            <div class="tsth-info-tile">
                                <p class="text-xs font-medium text-gray-500">Kode Karyawan</p>
                                <p class="text-sm font-semibold text-gray-800 mt-1"><?php echo e($user->employee_code); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="px-6 py-4 sm:px-8 bg-gray-50 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs text-gray-500">Ingin memperbarui email atau kata sandi?</span>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="<?php echo e(route('profile.edit')); ?>#email"
                           class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:border-emerald-300 hover:text-emerald-800 rounded-xl transition">
                            Ubah Email
                        </a>
                        <a href="<?php echo e(route('profile.edit')); ?>#password"
                           class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:border-emerald-300 hover:text-emerald-800 rounded-xl transition">
                            Ubah Password
                        </a>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if($photoUrl): ?>
            <div
                x-show="photoModalOpen"
                x-cloak
                x-transition.opacity
                @click.self="photoModalOpen = false"
                class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4"
            >
                <div class="relative max-w-2xl max-h-[85vh] flex items-center justify-center">
                    <button
                        type="button"
                        @click="photoModalOpen = false"
                        aria-label="Tutup foto"
                        class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-black/75 hover:bg-black text-white border border-white/25 flex items-center justify-center shadow-lg transition"
                    >
                        <span class="material-symbols-rounded" style="font-size:20px;">close</span>
                    </button>
                    <img
                        src="<?php echo e($photoUrl); ?>"
                        alt="Foto Profil"
                        class="max-h-[82vh] max-w-full w-auto rounded-2xl object-contain shadow-2xl"
                    >
                </div>
            </div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/profile/show.blade.php ENDPATH**/ ?>