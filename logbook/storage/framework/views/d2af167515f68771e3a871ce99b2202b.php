<?php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use App\Services\BirthdayNotificationService;
    use App\Services\WorkAnniversaryNotificationService;

    $user = auth()->user();
    $notifications = [];
    $urlGudang = rtrim(config('app.url_gudang', env('URL_GUDANG', 'http://localhost:8002')), '/');

    // Automatically check and dispatch birthday & work anniversary notifications for today if needed
    try {
        if ($user) {
            BirthdayNotificationService::checkAndDispatchTodayBirthdays();
        }
    } catch (\Throwable $e) {}

    try {
        if ($user) {
            WorkAnniversaryNotificationService::checkAndDispatchTodayAnniversaries();
        }
    } catch (\Throwable $e) {}

    // 1. Fetch Birthday & Work Anniversary Notifications from database for current user (only unread notifications)
    $dbBirthdayNotifications = [];
    $dbAnniversaryNotifications = [];
    $dbUnreadCount = 0;
    try {
        if ($user && Schema::hasTable('notifications')) {
            $dbBirthdayNotifications = $user->unreadNotifications()
                ->where('type', \App\Notifications\BirthdayNotification::class)
                ->latest()
                ->take(10)
                ->get();

            $dbAnniversaryNotifications = $user->unreadNotifications()
                ->where('type', \App\Notifications\WorkAnniversaryNotification::class)
                ->latest()
                ->take(10)
                ->get();

            $dbUnreadCount = $dbBirthdayNotifications->count() + $dbAnniversaryNotifications->count();
        }
    } catch (\Throwable $e) {}

    // 2. Fetch Warehouse / Escalation Notifications
    try {
        if ($user && Schema::hasTable('permintaan_barangs')) {
            $pending = DB::table('permintaan_barangs')
                ->leftJoin('barangs', 'permintaan_barangs.barang_id', '=', 'barangs.id')
                ->where('permintaan_barangs.status', 'Menunggu Approval')
                ->select(
                    'permintaan_barangs.*',
                    'barangs.nama_barang'
                )
                ->latest('permintaan_barangs.created_at')
                ->get();

            $pemohonNames = \App\Models\User::whereIn('id', $pending->pluck('user_id')->filter()->unique())
                ->pluck('name', 'id');

            $userDivName = '';
            if (!empty($user->division_id) && Schema::hasTable('divisions')) {
                $div = DB::table('divisions')->where('id', $user->division_id)->first();
                if ($div) $userDivName = strtolower($div->name);
            }

            $userDeptName = '';
            if (!empty($user->department_id) && Schema::hasTable('departments')) {
                $dept = DB::table('departments')->where('id', $user->department_id)->first();
                if ($dept) $userDeptName = strtolower($dept->name);
            }

            foreach ($pending as $p) {
                $createdAt = Carbon::parse($p->created_at);
                $hours = $createdAt->diffInHours(now());
                $days = $createdAt->diffInDays(now());
                $isGA = ($p->jenis_barang === 'lapangan'); // General Affair
                $isRdI = ($p->jenis_barang === 'lab');     // Riset dan Inovasi

                $namaBarang = $p->nama_barang ?? ('Barang #' . $p->barang_id);
                $pemohon = $pemohonNames[$p->user_id] ?? 'Karyawan';
                $qty = $p->jumlah . ' ' . $p->satuan_diminta;

                // 1. ESKALASI 7x24 JAM (>= 168 JAM) -> KEPALA DEPARTEMEN & PIMPINAN
                if ($hours >= 168) {
                    $shouldAdd = false;
                    if (in_array($user->role, ['pimpinan', 'web_admin', 'admin'])) {
                        $shouldAdd = true;
                    } elseif ($user->role === 'kepala_departemen') {
                        if ($isGA && ($user->department_id == 1 || str_contains($userDeptName, 'general') || empty($user->department_id))) {
                            $shouldAdd = true;
                        } elseif ($isRdI && ($user->department_id == 2 || str_contains($userDeptName, 'riset') || empty($user->department_id))) {
                            $shouldAdd = true;
                        }
                    } elseif ($user->role === 'kepala_divisi') {
                        if ($isGA && ($user->department_id == 1 || str_contains($userDivName, 'administrasi') || empty($user->department_id))) {
                            $shouldAdd = true;
                        } elseif ($isRdI && ($user->department_id == 2 || str_contains($userDivName, 'genomic') || empty($user->department_id))) {
                            $shouldAdd = true;
                        }
                    } elseif (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab')) {
                        $shouldAdd = true;
                    }

                    if ($shouldAdd) {
                        $notifications[] = [
                            'id' => $p->id,
                            'level' => 'kadep',
                            'urgency' => 'critical',
                            'badge' => 'Eskalasi Kadep (>7 Hari)',
                            'badge_color' => 'bg-red-100 text-red-800 border-red-200',
                            'icon' => 'warning',
                            'icon_color' => 'text-red-600 bg-red-100',
                            'card_bg' => 'bg-red-50/50 border-l-4 border-l-red-500',
                            'title' => "Permintaan Belum Diproses ({$days} Hari)",
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'pemohon' => $pemohon,
                            'kategori' => $isGA ? 'Gudang Lapangan (GA)' : 'Laboratorium (RdI)',
                            'message' => "Permintaan belum ditangani tim selama {$days} hari. Mohon pimpinan / kepala departemen mengingatkan bawahan terkait.",
                            'time_ago' => $createdAt->diffForHumans(),
                        ];
                    }
                }
                // 2. ESKALASI 3x24 JAM (>= 72 JAM) -> KEPALA DIVISI & PIMPINAN
                elseif ($hours >= 72) {
                    $shouldAdd = false;
                    $targetKadiv = $isGA ? 'Divisi Administrasi (GA)' : 'Divisi Genomic (RdI)';

                    if (in_array($user->role, ['pimpinan', 'web_admin', 'admin'])) {
                        $shouldAdd = true;
                    } elseif ($user->role === 'kepala_divisi') {
                        if ($isGA && ($user->department_id == 1 || str_contains($userDivName, 'administrasi') || empty($user->division_id))) {
                            $shouldAdd = true;
                        } elseif ($isRdI && ($user->department_id == 2 || str_contains($userDivName, 'genomic') || empty($user->division_id))) {
                            $shouldAdd = true;
                        }
                    } elseif (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab')) {
                        $shouldAdd = true;
                    }

                    if ($shouldAdd) {
                        $notifications[] = [
                            'id' => $p->id,
                            'level' => 'kadiv',
                            'urgency' => 'high',
                            'badge' => 'Perhatian Kadiv (>3 Hari)',
                            'badge_color' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'icon' => 'schedule',
                            'icon_color' => 'text-amber-600 bg-amber-100',
                            'card_bg' => 'bg-amber-50/50 border-l-4 border-l-amber-500',
                            'title' => "Permintaan Belum Diproses PIC ({$days} Hari)",
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'pemohon' => $pemohon,
                            'kategori' => $isGA ? 'Gudang Lapangan (GA)' : 'Laboratorium (RdI)',
                            'message' => "Permintaan belum ditangani PIC selama {$days} hari. Masuk ke notifikasi {$targetKadiv} untuk mengingatkan PIC.",
                            'time_ago' => $createdAt->diffForHumans(),
                        ];
                    }
                }
                // 3. ESKALASI 1x24 JAM (>= 24 JAM) -> PIC GUDANG / LAB
                elseif ($hours >= 24) {
                    $shouldAdd = false;
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $shouldAdd = true;
                    }

                    if ($shouldAdd) {
                        $notifications[] = [
                            'id' => $p->id,
                            'level' => 'pic',
                            'urgency' => 'medium',
                            'badge' => 'Perlu Tindakan PIC (>24 Jam)',
                            'badge_color' => 'bg-orange-100 text-orange-800 border-orange-200',
                            'icon' => 'pending_actions',
                            'icon_color' => 'text-orange-600 bg-orange-100',
                            'card_bg' => 'bg-orange-50/50 border-l-4 border-l-orange-400',
                            'title' => "Menunggu Tindakan PIC ({$hours} Jam)",
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'pemohon' => $pemohon,
                            'kategori' => $isGA ? 'Gudang Lapangan (GA)' : 'Laboratorium (RdI)',
                            'message' => "Permintaan menunggu approval / verifikasi Anda sejak lebih dari 24 jam lalu.",
                            'time_ago' => $createdAt->diffForHumans(),
                        ];
                    }
                }
                // 4. BARU (< 24 JAM) -> PIC GUDANG / LAB
                else {
                    $shouldAdd = false;
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $shouldAdd = true;
                    }

                    if ($shouldAdd) {
                        $notifications[] = [
                            'id' => $p->id,
                            'level' => 'baru',
                            'urgency' => 'normal',
                            'badge' => 'Permintaan Baru',
                            'badge_color' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'icon' => 'inbox',
                            'icon_color' => 'text-blue-600 bg-blue-100',
                            'card_bg' => 'bg-blue-50/30 border-l-4 border-l-blue-400',
                            'title' => "Permintaan Baru Masuk",
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'pemohon' => $pemohon,
                            'kategori' => $isGA ? 'Gudang Lapangan (GA)' : 'Laboratorium (RdI)',
                            'message' => "Permintaan baru menunggu tindakan dari Anda.",
                            'time_ago' => $createdAt->diffForHumans(),
                        ];
                    }
                }
            }

            // UNTUK PEMOHON BIASA: Notifikasi jika status permintaannya disetujui / siap diambil
            if (!in_array($user->role, ['pic_gudang', 'pic_lab', 'pimpinan', 'kepala_departemen', 'kepala_divisi', 'web_admin'])) {
                $myRequests = DB::table('permintaan_barangs')
                    ->leftJoin('barangs', 'permintaan_barangs.barang_id', '=', 'barangs.id')
                    ->where('permintaan_barangs.user_id', $user->id)
                    ->whereIn('permintaan_barangs.status', ['Menunggu Pengambilan', 'Pending (Jadwal Ulang)', 'Disetujui', 'Barang Diambil'])
                    ->select('permintaan_barangs.*', 'barangs.nama_barang')
                    ->latest('permintaan_barangs.updated_at')
                    ->take(5)
                    ->get();

                foreach ($myRequests as $mr) {
                    $namaBarang = $mr->nama_barang ?? ('Barang #' . $mr->barang_id);
                    $notifications[] = [
                        'id' => $mr->id,
                        'level' => 'pemohon',
                        'urgency' => 'normal',
                        'badge' => $mr->status,
                        'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'icon' => 'check_circle',
                        'icon_color' => 'text-emerald-600 bg-emerald-100',
                        'card_bg' => 'bg-white border-l-4 border-l-gray-200',
                        'title' => "Status: {$mr->status}",
                        'barang' => $namaBarang,
                        'qty' => $mr->jumlah . ' ' . $mr->satuan_diminta,
                        'pemohon' => 'Saya',
                        'kategori' => $mr->jenis_barang === 'lapangan' ? 'Gudang Lapangan' : 'Laboratorium',
                        'message' => "Permintaan {$namaBarang} ({$mr->jumlah} {$mr->satuan_diminta}) saat ini berstatus: {$mr->status}.",
                        'time_ago' => Carbon::parse($mr->updated_at)->diffForHumans(),
                    ];
                }
            }
        }
    } catch (\Throwable $e) {}

    // Total unread notifications count: Warehouse items count + unread birthday DB notifications
    $warehouseNotifCount = count($notifications);
    $totalBadgeCount = $warehouseNotifCount + $dbUnreadCount;
?>


<div class="relative" x-data="{
    notifOpen: false,
    selectedBirthday: null,
    birthdayModalOpen: false,
    unreadCount: <?php echo e($totalBadgeCount); ?>,
    birthdayNotifCount: <?php echo e(count($dbBirthdayNotifications)); ?>,
    anniversaryNotifCount: <?php echo e(count($dbAnniversaryNotifications)); ?>,
    markAsRead(id) {
        fetch('<?php echo e(url('/notifications')); ?>/' + id + '/read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const item = document.getElementById('notif-item-' + id);
                if (item) {
                    const isAnniv = item.classList.contains('anniversary-notif-item');
                    item.style.transition = 'all 0.3s ease';
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        item.remove();
                        if (isAnniv) {
                            this.anniversaryNotifCount = Math.max(0, this.anniversaryNotifCount - 1);
                            if (this.anniversaryNotifCount === 0) {
                                const annivHeader = document.getElementById('anniversary-header');
                                if (annivHeader) annivHeader.remove();
                            }
                        } else {
                            this.birthdayNotifCount = Math.max(0, this.birthdayNotifCount - 1);
                            if (this.birthdayNotifCount === 0) {
                                const header = document.getElementById('birthday-header');
                                if (header) header.remove();
                            }
                        }
                        if (this.birthdayNotifCount === 0 && this.anniversaryNotifCount === 0 && <?php echo e($warehouseNotifCount); ?> === 0) {
                            const emptyEl = document.getElementById('notif-empty-state');
                            if (emptyEl) emptyEl.style.display = 'block';
                        }
                    }, 300);
                }
                if (this.selectedBirthday && this.selectedBirthday.id === id) {
                    this.birthdayModalOpen = false;
                }
                this.unreadCount = Math.max(0, this.unreadCount - 1);
            }
        })
        .catch(err => console.error(err));
    },
    markAllRead() {
        fetch('<?php echo e(route('notifications.read-all')); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.birthday-notif-item, .anniversary-notif-item').forEach(el => {
                    el.style.transition = 'all 0.3s ease';
                    el.style.opacity = '0';
                    el.style.transform = 'translateX(20px)';
                    setTimeout(() => el.remove(), 300);
                });
                const header = document.getElementById('birthday-header');
                if (header) {
                    setTimeout(() => header.remove(), 300);
                }
                const annivHeader = document.getElementById('anniversary-header');
                if (annivHeader) {
                    setTimeout(() => annivHeader.remove(), 300);
                }
                this.birthdayNotifCount = 0;
                this.anniversaryNotifCount = 0;
                this.unreadCount = <?php echo e($warehouseNotifCount); ?>;
                if (<?php echo e($warehouseNotifCount); ?> === 0) {
                    setTimeout(() => {
                        const emptyEl = document.getElementById('notif-empty-state');
                        if (emptyEl) emptyEl.style.display = 'block';
                    }, 350);
                }
            }
        })
        .catch(err => console.error(err));
    },
    viewDetail(data) {
        this.selectedBirthday = data;
        this.birthdayModalOpen = true;
    }
}" @click.away="notifOpen = false">
    
    <button 
        @click="notifOpen = !notifOpen" 
        type="button" 
        class="relative w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20" 
        title="Buka Notifikasi"
        aria-label="Notifikasi"
    >
        <span class="material-symbols-rounded" style="font-size:20px;">notifications</span>
        <template x-if="unreadCount > 0">
            <span 
                x-text="unreadCount > 9 ? '9+' : unreadCount"
                class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-extrabold rounded-full flex items-center justify-center shadow-md animate-pulse">
            </span>
        </template>
    </button>

    
    <div 
        x-show="notifOpen" 
        x-transition:enter="transition ease-out duration-150" 
        x-transition:enter-start="opacity-0 scale-95 translate-y-1" 
        x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
        x-transition:leave="transition ease-in duration-100" 
        x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
        x-transition:leave-end="opacity-0 scale-95 translate-y-1" 
        class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden" 
        style="display:none;"
    >
        
        <div class="px-5 py-3.5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-rounded text-primary text-xl">notifications_active</span>
                <h3 class="font-bold text-gray-900 text-sm">Notifikasi</h3>
            </div>
            <div class="flex items-center gap-2">
                <?php if($dbUnreadCount > 0): ?>
                    <button 
                        @click="markAllRead()" 
                        type="button" 
                        class="text-[10px] font-semibold text-blue-600 hover:text-blue-800 transition"
                        title="Tandai semua notifikasi sudah dibaca"
                    >
                        Tandai Semua Dibaca
                    </button>
                <?php endif; ?>
                <template x-if="unreadCount > 0">
                    <span class="text-[11px] font-extrabold bg-red-100 text-red-700 px-2 py-0.5 rounded-full" x-text="unreadCount + ' Baru'">
                    </span>
                </template>
                <template x-if="unreadCount === 0">
                    <span class="text-[11px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                        Semua Terbaca
                    </span>
                </template>
            </div>
        </div>

        
        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100 custom-scrollbar">
            
            <?php if(count($dbBirthdayNotifications) > 0): ?>
                <div id="birthday-header" class="bg-gray-50/70 px-4 py-1.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                    <span class="material-symbols-rounded text-xs text-[#054439]">cake</span>
                    <span>Ulang Tahun Karyawan</span>
                </div>
                <?php $__currentLoopData = $dbBirthdayNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $data = $notif->data;
                        $empName = $data['employee_name'] ?? 'Karyawan';
                        $empDept = $data['employee_department'] ?? '';
                        $empDiv = $data['employee_division'] ?? '';
                        $empPhoto = $data['employee_photo'] ?? null;
                        $empPhotoUrl = $empPhoto
                            ? (file_exists(public_path('storage/' . $empPhoto))
                                ? asset('storage/' . $empPhoto)
                                : route('storage.public', ['path' => $empPhoto]))
                            : null;
                        $birthDate = $data['birth_date'] ?? '';
                        $greeting = $data['message'] ?? '';
                        $detailJson = json_encode([
                            'id' => $notif->id,
                            'kind' => 'birthday',
                            'modal_title' => 'Ulang Tahun Karyawan',
                            'name' => $empName,
                            'department' => $empDept,
                            'division' => $empDiv,
                            'photo' => $empPhotoUrl,
                            'birth_date' => $birthDate,
                            'message' => $greeting,
                            'time_ago' => $notif->created_at->diffForHumans(),
                        ]);
                    ?>
                    <div 
                        id="notif-item-<?php echo e($notif->id); ?>" 
                        class="p-4 bg-white transition-colors birthday-notif-item"
                    >
                        <div class="flex items-start gap-3">
                            
                            <?php if($empPhotoUrl): ?>
                                <img src="<?php echo e($empPhotoUrl); ?>" alt="<?php echo e($empName); ?>" class="w-9 h-9 rounded-full object-cover shrink-0 mt-0.5 ring-2 ring-[#054439]/40">
                            <?php else: ?>
                                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-[#054439] flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                    <span class="material-symbols-rounded" style="font-size:20px;">cake</span>
                                </div>
                            <?php endif; ?>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border bg-emerald-100 text-[#054439] border-emerald-200 flex items-center gap-1">
                                        <span class="material-symbols-rounded text-[11px]">celebration</span>
                                        Ulang Tahun
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="unread-indicator w-2 h-2 rounded-full bg-[#054439]"></span>
                                        <span class="text-[10px] text-gray-400 font-medium shrink-0">
                                            <?php echo e($notif->created_at->diffForHumans()); ?>

                                        </span>
                                    </div>
                                </div>

                                <p class="text-xs font-bold text-gray-900 leading-snug">
                                    Selamat Ulang Tahun, <span class="text-[#054439]"><?php echo e($empName); ?></span>! 🎂
                                </p>

                                <?php if($empDiv || $empDept): ?>
                                    <p class="text-[11px] text-gray-500 mt-0.5">
                                        <?php echo e($empDiv ? $empDiv : $empDept); ?>

                                    </p>
                                <?php endif; ?>

                                <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-white p-2 rounded-lg border border-gray-200 shadow-2xs">
                                    <?php echo e(Str::limit($greeting, 110)); ?>

                                </p>

                                <div class="mt-2.5 flex items-center justify-between gap-2">
                                    <button 
                                        type="button" 
                                        @click="viewDetail(<?php echo e($detailJson); ?>)"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#054439] transition"
                                    >
                                        <span class="material-symbols-rounded text-sm">visibility</span>
                                        <span>Lihat Detail</span>
                                    </button>

                                    <button 
                                        type="button" 
                                        @click="markAsRead('<?php echo e($notif->id); ?>')"
                                        class="mark-read-btn inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-lg text-[10px] font-semibold shadow-2xs transition"
                                    >
                                        <span class="material-symbols-rounded text-xs text-[#054439]">done_all</span>
                                        <span>Tandai Sudah Dibaca</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            
            <?php if(count($dbAnniversaryNotifications) > 0): ?>
                <div id="anniversary-header" class="bg-gray-50/70 px-4 py-1.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                    <span class="material-symbols-rounded text-xs text-gray-600">workspace_premium</span>
                    <span>Peringatan Masa Kerja</span>
                </div>
                <?php $__currentLoopData = $dbAnniversaryNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $data = $notif->data;
                        $empName = $data['employee_name'] ?? 'Karyawan';
                        $empDept = $data['employee_department'] ?? '';
                        $empDiv = $data['employee_division'] ?? '';
                        $empPhoto = $data['employee_photo'] ?? null;
                        $empPhotoUrl = $empPhoto
                            ? (file_exists(public_path('storage/' . $empPhoto))
                                ? asset('storage/' . $empPhoto)
                                : route('storage.public', ['path' => $empPhoto]))
                            : null;
                        $yearsWorked = (int) ($data['years_worked'] ?? 1);
                        $joinDate = $data['join_date'] ?? '';
                        $greeting = $data['message'] ?? "Selamat! Anda sudah bekerja di TSTH2 selama {$yearsWorked} tahun.";
                        $detailJson = json_encode([
                            'id' => $notif->id,
                            'kind' => 'anniversary',
                            'modal_title' => "Masa Kerja {$yearsWorked} Tahun",
                            'name' => $empName,
                            'department' => $empDept,
                            'division' => $empDiv,
                            'photo' => $empPhotoUrl,
                            'birth_date' => $joinDate ? 'Tanggal Masuk: ' . $joinDate : '',
                            'message' => $greeting,
                            'time_ago' => $notif->created_at->diffForHumans(),
                        ]);
                    ?>
                    <div
                        id="notif-item-<?php echo e($notif->id); ?>"
                        class="p-4 bg-white transition-colors anniversary-notif-item"
                    >
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <span class="material-symbols-rounded" style="font-size:20px;">workspace_premium</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border bg-amber-50 text-amber-800 border-amber-200 flex items-center gap-1">
                                        <span class="material-symbols-rounded text-[11px]">military_tech</span>
                                        Masa Kerja <?php echo e($yearsWorked); ?> Tahun
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] text-gray-400 font-medium shrink-0">
                                            <?php echo e($notif->created_at->diffForHumans()); ?>

                                        </span>
                                    </div>
                                </div>

                                <p class="text-xs font-bold text-gray-900 leading-snug">
                                    Anda sudah bekerja di TSTH2 selama <?php echo e($yearsWorked); ?> tahun
                                </p>

                                <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-white p-2 rounded-lg border border-gray-200 shadow-2xs">
                                    <?php echo e(Str::limit($greeting, 110)); ?>

                                </p>

                                <div class="mt-2.5 flex items-center justify-between gap-2">
                                    <button
                                        type="button"
                                        @click="viewDetail(<?php echo e($detailJson); ?>)"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-gray-700 transition"
                                    >
                                        <span class="material-symbols-rounded text-sm">visibility</span>
                                        <span>Lihat Detail</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="markAsRead('<?php echo e($notif->id); ?>')"
                                        class="mark-read-btn inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-lg text-[10px] font-semibold shadow-2xs transition"
                                    >
                                        <span class="material-symbols-rounded text-xs text-gray-700">done_all</span>
                                        <span>Tandai Sudah Dibaca</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            
            <?php if(count($notifications) > 0): ?>
                <div class="bg-gray-50/70 px-4 py-1.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                    <span class="material-symbols-rounded text-xs text-blue-500">inventory_2</span>
                    <span>Permintaan Barang & Eskalasi</span>
                </div>
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4 hover:bg-gray-50/80 transition-colors <?php echo e($n['card_bg']); ?>">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg <?php echo e($n['icon_color']); ?> flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-rounded" style="font-size:18px;"><?php echo e($n['icon']); ?></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border <?php echo e($n['badge_color']); ?>">
                                        <?php echo e($n['badge']); ?>

                                    </span>
                                    <span class="text-[10px] text-gray-400 font-medium shrink-0">
                                        <?php echo e($n['time_ago']); ?>

                                    </span>
                                </div>

                                <p class="text-xs font-bold text-gray-900 leading-snug">
                                    <?php echo e($n['barang']); ?> <span class="text-gray-500 font-normal">(<?php echo e($n['qty']); ?>)</span>
                                </p>

                                <p class="text-[11px] text-gray-500 mt-0.5">
                                    Pemohon: <strong class="text-gray-700"><?php echo e($n['pemohon']); ?></strong> &bull; <span class="text-primary font-medium"><?php echo e($n['kategori']); ?></span>
                                </p>

                                <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-white/70 p-1.5 rounded-lg border border-gray-100">
                                    <?php echo e($n['message']); ?>

                                </p>

                                <div class="mt-2 flex items-center justify-end">
                                    <a href="<?php echo e($urlGudang); ?>/permintaan" class="inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-primary border border-gray-200 rounded-lg text-[10px] font-bold shadow-sm transition-all group">
                                        <span>Tinjau Permintaan</span>
                                        <span class="material-symbols-rounded text-xs group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            
            <div id="notif-empty-state" class="py-10 px-6 text-center text-gray-400" style="<?php echo e((count($dbBirthdayNotifications) === 0 && count($dbAnniversaryNotifications) === 0 && count($notifications) === 0) ? '' : 'display:none;'); ?>">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                    <span class="material-symbols-rounded text-2xl">check_circle</span>
                </div>
                <p class="text-xs font-bold text-gray-700">Tidak Ada Notifikasi Baru</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Semua notifikasi dan tugas Anda sudah tertangani dengan baik.</p>
            </div>
        </div>
    </div>

    
    <div 
        x-show="birthdayModalOpen" 
        x-transition:enter="transition ease-out duration-200" 
        x-transition:enter-start="opacity-0" 
        x-transition:enter-end="opacity-100" 
        x-transition:leave="transition ease-in duration-150" 
        x-transition:leave-start="opacity-100" 
        x-transition:leave-end="opacity-0" 
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs p-4" 
        style="display:none;"
    >
        <div 
            @click.away="birthdayModalOpen = false" 
            class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 overflow-hidden transform transition-all"
        >
            
            <div class="bg-gradient-to-r from-[#054439] via-[#085a4c] to-[#0d7362] px-6 py-6 text-white relative" style="background: linear-gradient(135deg, #054439 0%, #085a4c 50%, #0d7362 100%) !important; color: #ffffff !important;">
                <button 
                    @click="birthdayModalOpen = false" 
                    type="button" 
                    class="absolute top-4 right-4 text-white/80 hover:text-white transition"
                    style="color: rgba(255, 255, 255, 0.85) !important; background: transparent; border: none; cursor: pointer;"
                >
                    <span class="material-symbols-rounded text-xl" style="color: #ffffff !important;">close</span>
                </button>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-2xl shadow-inner" style="background-color: rgba(255, 255, 255, 0.2) !important;">
                        <template x-if="selectedBirthday?.kind === 'anniversary'">
                            <span class="material-symbols-rounded" style="font-size: 26px; color: #ffffff !important;">workspace_premium</span>
                        </template>
                        <template x-if="selectedBirthday?.kind !== 'anniversary'">
                            <span style="font-size: 24px; line-height: 1;">🎂</span>
                        </template>
                    </div>
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full text-white" style="background-color: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; display: inline-block;">
                            Notifikasi
                        </span>
                        <h4 class="text-lg font-extrabold text-white mt-1" style="color: #ffffff !important; margin-top: 4px; font-weight: 800;" x-text="selectedBirthday?.modal_title || 'Ulang Tahun Karyawan'">Ulang Tahun Karyawan</h4>
                    </div>
                </div>
            </div>

            
            <template x-if="selectedBirthday">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                        <template x-if="selectedBirthday.photo">
                            <img :src="selectedBirthday.photo" :alt="selectedBirthday.name" class="w-14 h-14 rounded-full object-cover ring-4 ring-emerald-100">
                        </template>
                        <template x-if="!selectedBirthday.photo">
                            <div
                                class="w-14 h-14 rounded-full flex items-center justify-center text-2xl font-bold ring-4"
                                :class="selectedBirthday.kind === 'anniversary' ? 'bg-amber-50 text-amber-700 ring-amber-100' : 'bg-emerald-100 text-[#054439] ring-emerald-50'"
                            >
                                <span class="material-symbols-rounded text-3xl" x-text="selectedBirthday.kind === 'anniversary' ? 'workspace_premium' : 'cake'">cake</span>
                            </div>
                        </template>
                        <div>
                            <h3 class="text-base font-bold text-gray-900" x-text="selectedBirthday.name"></h3>
                            <p class="text-xs text-gray-500" x-text="(selectedBirthday.division ? selectedBirthday.division + ' &bull; ' : '') + (selectedBirthday.department || '')"></p>
                            <p class="text-xs text-[#054439] font-semibold mt-0.5 flex items-center gap-1">
                                <span class="material-symbols-rounded text-xs">calendar_today</span>
                                <span x-text="selectedBirthday.birth_date"></span>
                            </p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-50/60 to-teal-50/40 rounded-xl p-4 border border-emerald-100/70 mb-5">
                        <p class="text-xs font-semibold text-[#054439] mb-1 flex items-center gap-1">
                            <span class="material-symbols-rounded text-sm text-[#054439]" x-text="selectedBirthday.kind === 'anniversary' ? 'military_tech' : 'celebration'">celebration</span>
                            <span x-text="selectedBirthday.kind === 'anniversary' ? 'Apresiasi Masa Kerja:' : 'Ucapan Selamat & Doa:'">Ucapan Selamat &amp; Doa:</span>
                        </p>
                        <p class="text-sm text-gray-700 leading-relaxed italic" x-text="'“' + selectedBirthday.message + '”'"></p>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">
                        <button 
                            type="button" 
                            @click="markAsRead(selectedBirthday.id)" 
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#054439] hover:bg-[#032e26] text-white rounded-xl text-xs font-bold transition shadow-sm"
                        >
                            <span class="material-symbols-rounded text-sm">done_all</span>
                            <span>Tandai Sudah Dibaca</span>
                        </button>

                        <button 
                            type="button" 
                            @click="birthdayModalOpen = false" 
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/partials/notification-dropdown.blade.php ENDPATH**/ ?>