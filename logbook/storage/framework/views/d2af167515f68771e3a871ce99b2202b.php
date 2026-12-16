<?php
    $notifUser = auth()->user();
    $notifSummary = $notifUser
        ? \App\Services\UnifiedNotificationService::getSummaryForUser($notifUser)
        : [
            'total_unread' => 0,
            'unread_db_count' => 0,
            'unread_warehouse_count' => 0,
            'db_notifications' => [],
            'warehouse_items' => [],
            'read_keys' => [],
        ];
    $urlGudang = \App\Services\TsthUrl::gudang();
    $allPermintaanUrl = (\Illuminate\Support\Facades\Route::has('permintaan.index') && \Illuminate\Support\Facades\Schema::connection('mysql')->hasTable('permintaan_barangs'))
        ? url('/permintaan')
        : (\Illuminate\Support\Facades\Route::has('sso.jump') ? route('sso.jump', ['portal' => 'warehouse', 'target' => '/permintaan']) : ($urlGudang . '/permintaan'));
?>

<div class="relative"
     x-data="{
         notifOpen: false,
         birthdayModalOpen: false,
         selectedDetail: null,
         dbNotifs: <?php echo \Illuminate\Support\Js::from($notifSummary['db_notifications'])->toHtml() ?>,
         warehouseItems: <?php echo \Illuminate\Support\Js::from($notifSummary['warehouse_items'])->toHtml() ?>,
         totalUnread: <?php echo e((int) $notifSummary['total_unread']); ?>,
         lastSyncAt: Date.now(),
         pollTimer: null,
         init() {
             if (!<?php echo e(auth()->check() ? 'true' : 'false'); ?>) return;
             document.addEventListener('visibilitychange', () => {
                 if (!document.hidden) {
                     this.refreshSummary(true);
                 }
             });
             window.addEventListener('focus', () => {
                 this.refreshSummary(false);
             });
             this.pollTimer = setInterval(() => {
                 if (!document.hidden) {
                     this.refreshSummary(true);
                 }
             }, 20000);
         },
         applySummary(summary) {
             if (!summary) return;
             this.dbNotifs = Array.isArray(summary.db_notifications) ? summary.db_notifications : [];
             this.warehouseItems = Array.isArray(summary.warehouse_items) ? summary.warehouse_items : [];
             this.totalUnread = Number(summary.total_unread || 0);
         },
         refreshSummary(force = false) {
             const now = Date.now();
             if (!force && (now - this.lastSyncAt) < 2500) return;
             this.lastSyncAt = now;
             fetch('<?php echo e(route('notifications.summary')); ?>?bg=1', {
                 method: 'GET',
                 headers: {
                     'Accept': 'application/json',
                     'X-Background-Poll': '1'
                 }
             })
             .then(res => {
                 if (res.status === 401) {
                     if (this.pollTimer) clearInterval(this.pollTimer);
                     return null;
                 }
                 return res.ok ? res.json() : null;
             })
             .then(data => {
                 if (data && data.success) {
                     this.applySummary(data);
                 }
             })
             .catch(() => {});
         },
         viewDetail(item) {
             this.selectedDetail = item;
             this.birthdayModalOpen = true;
         },
         markDbRead(id) {
             fetch('<?php echo e(url('/notifications')); ?>/' + encodeURIComponent(id) + '/read', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                     'Accept': 'application/json'
                 }
             })
             .then(res => res.ok ? res.json() : null)
             .then(data => {
                 if (data && data.success) {
                     if (data.summary) {
                         this.applySummary(data.summary);
                     } else {
                         this.dbNotifs = this.dbNotifs.filter(n => n.id !== id);
                         this.recomputeUnread();
                     }
                     if (this.selectedDetail && this.selectedDetail.id === id) {
                         this.birthdayModalOpen = false;
                     }
                 }
             })
             .catch(() => {});
         },
         markKeyRead(item) {
             if (!item || item.is_read) return;
             item.is_read = true;
             this.recomputeUnread();
             fetch('<?php echo e(route('notifications.read-key')); ?>', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                     'Accept': 'application/json'
                 },
                 body: JSON.stringify({ key: item.key })
             })
             .then(res => res.ok ? res.json() : null)
             .then(data => {
                 if (data && data.summary) {
                     this.applySummary(data.summary);
                 }
             })
             .catch(() => {});
         },
         markAllRead() {
             this.dbNotifs = [];
             this.warehouseItems.forEach(w => { w.is_read = true; });
             this.totalUnread = 0;
             fetch('<?php echo e(route('notifications.read-all')); ?>', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                     'Accept': 'application/json'
                 }
             })
             .then(res => res.ok ? res.json() : null)
             .then(data => {
                 if (data && data.summary) {
                     this.applySummary(data.summary);
                 }
             })
             .catch(() => {});
         },
         recomputeUnread() {
             const whUnread = this.warehouseItems.filter(w => !w.is_read).length;
             this.totalUnread = this.dbNotifs.length + whUnread;
         }
     }"
     @click.away="notifOpen = false">

    
    <button
        @click="notifOpen = !notifOpen; if (notifOpen) refreshSummary(true);"
        type="button"
        class="relative w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20"
        title="Buka Notifikasi"
        aria-label="Notifikasi"
    >
        <span class="material-symbols-rounded" style="font-size:20px;">notifications</span>
        <span x-show="totalUnread > 0"
              x-text="totalUnread > 9 ? '9+' : totalUnread"
              style="<?php echo e(((int) $notifSummary['total_unread']) > 0 ? '' : 'display:none;'); ?>"
              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-extrabold rounded-full flex items-center justify-center shadow-md"><?php echo e(((int) $notifSummary['total_unread']) > 9 ? '9+' : ((int) $notifSummary['total_unread'] ?: '')); ?></span>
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
        
        <div class="px-5 py-3.5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-rounded text-primary text-xl">notifications_active</span>
                <h3 class="font-bold text-gray-900 text-sm">Notifikasi</h3>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="totalUnread > 0">
                    <button type="button" @click="markAllRead()" class="text-[10px] font-bold text-blue-600 hover:underline">
                        Tandai Semua Dibaca
                    </button>
                </template>
                <span x-show="totalUnread > 0"
                      style="display:none;"
                      class="text-[11px] font-extrabold bg-red-100 text-red-700 px-2 py-0.5 rounded-full">
                    <span x-text="totalUnread"></span> Baru
                </span>
                <span x-show="totalUnread === 0"
                      style="display:none;"
                      class="text-[11px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                    Semua Terbaca
                </span>
            </div>
        </div>

        
        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100 custom-scrollbar">
            
            <template x-if="dbNotifs.length > 0">
                <div>
                    <div class="bg-gray-50/70 px-4 py-1.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                        <span class="material-symbols-rounded text-xs text-emerald-700">celebration</span>
                        <span>Apresiasi &amp; Momen Karyawan</span>
                    </div>
                    <template x-for="n in dbNotifs" :key="n.id">
                        <div class="p-4 bg-white hover:bg-gray-50/70 transition-colors border-l-4 border-l-emerald-700">
                            <div class="flex items-start gap-3">
                                <template x-if="n.photo">
                                    <img :src="n.photo" :alt="n.headline" class="w-9 h-9 rounded-full object-cover shrink-0 mt-0.5 ring-2 ring-emerald-700/30">
                                </template>
                                <template x-if="!n.photo">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 shadow-sm"
                                         :class="n.kind === 'anniversary' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-800'">
                                        <span class="material-symbols-rounded" style="font-size:20px;" x-text="n.kind === 'anniversary' ? 'workspace_premium' : 'cake'"></span>
                                    </div>
                                </template>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border" :class="n.badge_color" x-text="n.badge"></span>
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            <span class="text-[10px] text-gray-400 font-medium shrink-0" x-text="n.time_ago"></span>
                                        </div>
                                    </div>

                                    <p class="text-xs font-bold text-gray-900 leading-snug" x-text="n.title"></p>
                                    <template x-if="n.meta">
                                        <p class="text-[11px] text-gray-500 mt-0.5" x-text="n.meta"></p>
                                    </template>
                                    <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-gray-50 p-2 rounded-lg border border-gray-100" x-text="n.short_text"></p>

                                    <div class="mt-2.5 flex items-center justify-between gap-2">
                                        <button type="button" @click="viewDetail(n)" class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-800 hover:underline">
                                            <span class="material-symbols-rounded text-sm">visibility</span>
                                            <span>Lihat Detail</span>
                                        </button>
                                        <button type="button" @click="markDbRead(n.id)" class="inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-lg text-[10px] font-semibold transition">
                                            <span class="material-symbols-rounded text-xs text-gray-700">done_all</span>
                                            <span>Tandai Sudah Dibaca</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            
            <template x-if="warehouseItems.length > 0">
                <div>
                    <div class="bg-gray-50/70 px-4 py-1.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase flex items-center gap-1.5">
                        <span class="material-symbols-rounded text-xs text-blue-600">inventory_2</span>
                        <span>Permintaan Barang &amp; Gudang</span>
                    </div>
                    <template x-for="w in warehouseItems" :key="w.key">
                        <div @click="markKeyRead(w)"
                             :class="!w.is_read ? 'bg-red-50/40 border-l-4 border-l-red-500' : 'bg-white'"
                             class="p-4 hover:bg-gray-50/80 transition-colors cursor-pointer">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5 relative" :class="w.icon_color">
                                    <span class="material-symbols-rounded" style="font-size:18px;" x-text="w.icon"></span>
                                    <span x-show="!w.is_read"
                                          style="display:none;"
                                          class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border" :class="w.badge_color" x-text="w.badge"></span>
                                        <span class="text-[10px] text-gray-400 font-medium shrink-0" x-text="w.time_ago"></span>
                                    </div>

                                    <p class="text-xs font-bold text-gray-900 leading-snug">
                                        <span x-text="w.barang"></span>
                                        <span class="text-gray-500 font-normal" x-text="'(' + w.qty + ')'"></span>
                                    </p>

                                    <p class="text-[11px] text-gray-500 mt-0.5" x-text="w.meta"></p>
                                    <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-white/80 p-1.5 rounded-lg border border-gray-100" x-text="w.message"></p>

                                    <div class="mt-2 flex items-center justify-end">
                                        <a :href="w.url"
                                           @click="markKeyRead(w)"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-primary border border-gray-200 rounded-lg text-[10px] font-bold shadow-sm transition-all group">
                                            <span x-text="w.cta"></span>
                                            <span class="material-symbols-rounded text-xs group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            
            <template x-if="dbNotifs.length === 0 && warehouseItems.length === 0">
                <div class="py-10 px-6 text-center text-gray-400">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                        <span class="material-symbols-rounded text-2xl">check_circle</span>
                    </div>
                    <p class="text-xs font-bold text-gray-700">Tidak Ada Notifikasi Baru</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Semua notifikasi dan tugas Anda sudah tertangani dengan baik.</p>
                </div>
            </template>
        </div>

        
        <div class="p-2.5 border-t border-gray-100 bg-gray-50/50 text-center">
            <a href="<?php echo e($allPermintaanUrl); ?>" class="text-xs text-primary hover:text-primary-light font-bold flex items-center justify-center gap-1">
                <span>Buka Daftar Permintaan Barang</span>
                <span class="material-symbols-rounded text-sm">open_in_new</span>
            </a>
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
                        <template x-if="selectedDetail?.kind === 'anniversary'">
                            <span class="material-symbols-rounded" style="font-size: 26px; color: #ffffff !important;">workspace_premium</span>
                        </template>
                        <template x-if="selectedDetail?.kind !== 'anniversary'">
                            <span style="font-size: 24px; line-height: 1;">🎂</span>
                        </template>
                    </div>
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded-full text-white" style="background-color: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; display: inline-block;">
                            Notifikasi
                        </span>
                        <h4 class="text-lg font-extrabold text-white mt-1" style="color: #ffffff !important; margin-top: 4px; font-weight: 800;" x-text="selectedDetail?.modal_title || 'Notifikasi Karyawan'"></h4>
                    </div>
                </div>
            </div>

            <template x-if="selectedDetail">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                        <template x-if="selectedDetail.photo">
                            <img :src="selectedDetail.photo" :alt="selectedDetail.headline" class="w-14 h-14 rounded-full object-cover ring-4 ring-emerald-100">
                        </template>
                        <template x-if="!selectedDetail.photo">
                            <div
                                class="w-14 h-14 rounded-full flex items-center justify-center text-2xl font-bold ring-4"
                                :class="selectedDetail.kind === 'anniversary' ? 'bg-amber-50 text-amber-700 ring-amber-100' : 'bg-emerald-100 text-[#054439] ring-emerald-50'"
                            >
                                <span class="material-symbols-rounded text-3xl" x-text="selectedDetail.kind === 'anniversary' ? 'workspace_premium' : 'cake'">cake</span>
                            </div>
                        </template>
                        <div>
                            <h3 class="text-base font-bold text-gray-900" x-text="selectedDetail.headline"></h3>
                            <p class="text-xs text-gray-500" x-text="(selectedDetail.division ? selectedDetail.division + ' • ' : '') + (selectedDetail.department || '')"></p>
                            <template x-if="selectedDetail.birth_date">
                                <p class="text-xs text-[#054439] font-semibold mt-0.5 flex items-center gap-1">
                                    <span class="material-symbols-rounded text-xs">calendar_today</span>
                                    <span x-text="selectedDetail.birth_date"></span>
                                </p>
                            </template>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-50/60 to-teal-50/40 rounded-xl p-4 border border-emerald-100/70 mb-5">
                        <p class="text-xs font-semibold text-[#054439] mb-1 flex items-center gap-1">
                            <span class="material-symbols-rounded text-sm text-[#054439]" x-text="selectedDetail.kind === 'anniversary' ? 'military_tech' : 'celebration'">celebration</span>
                            <span x-text="selectedDetail.kind === 'anniversary' ? 'Apresiasi Masa Kerja:' : 'Ucapan Selamat & Doa:'"></span>
                        </p>
                        <p class="text-sm text-gray-700 leading-relaxed italic" x-text="'“' + selectedDetail.greeting + '”'"></p>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">
                        <button
                            type="button"
                            @click="markDbRead(selectedDetail.id)"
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