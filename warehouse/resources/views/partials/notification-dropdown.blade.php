@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $user = auth()->user();
    $notifications = [];
    $urlGudang = rtrim(config('app.url_gudang', env('URL_GUDANG', 'http://localhost:8002')), '/');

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
                $isGA = ($p->jenis_barang === 'lapangan');
                $isRdI = ($p->jenis_barang === 'lab');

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
                            'key' => "permintaan-kadep-{$p->id}",
                            'badge' => 'Eskalasi Kadep (>7 Hari)',
                            'badge_color' => 'bg-red-100 text-red-800 border-red-200',
                            'icon' => 'warning',
                            'icon_color' => 'text-red-600 bg-red-100',
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'meta' => "Pemohon: {$pemohon} · " . ($isGA ? 'Gudang GA' : 'Lab RdI'),
                            'message' => "Permintaan belum ditangani tim selama {$days} hari.",
                            'time_ago' => $createdAt->diffForHumans(),
                            'url' => "{$urlGudang}/permintaan",
                            'cta' => 'Tinjau Permintaan',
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
                            'key' => "permintaan-kadiv-{$p->id}",
                            'badge' => 'Perhatian Kadiv (>3 Hari)',
                            'badge_color' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'icon' => 'schedule',
                            'icon_color' => 'text-amber-600 bg-amber-100',
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'meta' => "Pemohon: {$pemohon} · " . ($isGA ? 'Gudang GA' : 'Lab RdI'),
                            'message' => "Permintaan belum ditangani PIC selama {$days} hari ({$targetKadiv}).",
                            'time_ago' => $createdAt->diffForHumans(),
                            'url' => "{$urlGudang}/permintaan",
                            'cta' => 'Tinjau Permintaan',
                        ];
                    }
                }
                // 3. ESKALASI 1x24 JAM (>= 24 JAM) -> PIC GUDANG / LAB
                elseif ($hours >= 24) {
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $notifications[] = [
                            'key' => "permintaan-pic-{$p->id}",
                            'badge' => 'Perlu Tindakan PIC (>24 Jam)',
                            'badge_color' => 'bg-orange-100 text-orange-800 border-orange-200',
                            'icon' => 'pending_actions',
                            'icon_color' => 'text-orange-600 bg-orange-100',
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'meta' => "Pemohon: {$pemohon} · " . ($isGA ? 'Gudang GA' : 'Lab RdI'),
                            'message' => "Permintaan menunggu persetujuan Anda sejak lebih dari 24 jam lalu.",
                            'time_ago' => $createdAt->diffForHumans(),
                            'url' => "{$urlGudang}/permintaan",
                            'cta' => 'Tinjau Permintaan',
                        ];
                    }
                }
                // 4. BARU (< 24 JAM) -> PIC GUDANG / LAB
                else {
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $notifications[] = [
                            'key' => "permintaan-baru-{$p->id}",
                            'badge' => 'Permintaan Baru',
                            'badge_color' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'icon' => 'inbox',
                            'icon_color' => 'text-blue-600 bg-blue-100',
                            'barang' => $namaBarang,
                            'qty' => $qty,
                            'meta' => "Pemohon: {$pemohon} · " . ($isGA ? 'Gudang GA' : 'Lab RdI'),
                            'message' => "Permintaan baru menunggu tindakan dari Anda.",
                            'time_ago' => $createdAt->diffForHumans(),
                            'url' => "{$urlGudang}/permintaan",
                            'cta' => 'Tinjau Permintaan',
                        ];
                    }
                }
            }

            // UNTUK PIC GUDANG / LAB / WEB ADMIN: Notifikasi Stok Habis & Kadaluarsa
            if (in_array($user->role, ['pic_gudang', 'pic_lab', 'web_admin']) && Schema::hasTable('barangs') && Schema::hasTable('barang_batches')) {
                $jenisFilter = $user->role === 'pic_gudang' ? 'lapangan' : ($user->role === 'pic_lab' ? 'lab' : null);

                // A. Barang dengan total stok HABIS (<= 0)
                $stokHabisQuery = DB::table('barangs')
                    ->leftJoin('barang_batches', 'barangs.id', '=', 'barang_batches.barang_id')
                    ->select('barangs.id', 'barangs.nama_barang', 'barangs.kode_barang', 'barangs.jenis_barang', 'barangs.lokasi_blok', DB::raw('COALESCE(SUM(barang_batches.stok), 0) as total_stok'))
                    ->groupBy('barangs.id', 'barangs.nama_barang', 'barangs.kode_barang', 'barangs.jenis_barang', 'barangs.lokasi_blok')
                    ->havingRaw('COALESCE(SUM(barang_batches.stok), 0) <= 0');

                if ($jenisFilter) {
                    $stokHabisQuery->where('barangs.jenis_barang', $jenisFilter);
                }

                foreach ($stokHabisQuery->limit(10)->get() as $item) {
                    $notifications[] = [
                        'key' => "stok-habis-{$item->id}",
                        'badge' => 'Stok Habis',
                        'badge_color' => 'bg-red-100 text-red-800 border-red-200',
                        'icon' => 'inventory_2',
                        'icon_color' => 'text-red-600 bg-red-100',
                        'barang' => $item->nama_barang,
                        'qty' => '0 (Habis)',
                        'meta' => "Lokasi: {$item->lokasi_blok} · " . ($item->jenis_barang === 'lab' ? 'Lab RdI' : 'Gudang GA'),
                        'message' => "Stok barang ini sudah habis. Segera lakukan restock jika masih dibutuhkan.",
                        'time_ago' => 'Perlu Restock',
                        'url' => "{$urlGudang}/gudang/{$item->id}",
                        'cta' => 'Lihat Barang',
                    ];
                }

                // B. Batch yang sudah KADALUARSA (stok > 0 & tanggal_kadaluarsa < hari ini)
                $expiredQuery = DB::table('barang_batches')
                    ->join('barangs', 'barang_batches.barang_id', '=', 'barangs.id')
                    ->where('barang_batches.stok', '>', 0)
                    ->whereNotNull('barang_batches.tanggal_kadaluarsa')
                    ->whereDate('barang_batches.tanggal_kadaluarsa', '<', now()->toDateString())
                    ->select('barang_batches.id as batch_id', 'barang_batches.batch_no', 'barang_batches.stok', 'barang_batches.tanggal_kadaluarsa', 'barangs.id as barang_id', 'barangs.nama_barang', 'barangs.jenis_barang', 'barangs.lokasi_blok');

                if ($jenisFilter) {
                    $expiredQuery->where('barangs.jenis_barang', $jenisFilter);
                }

                foreach ($expiredQuery->limit(10)->get() as $exp) {
                    $tgl = Carbon::parse($exp->tanggal_kadaluarsa)->format('d M Y');
                    $notifications[] = [
                        'key' => "expired-{$exp->batch_id}",
                        'badge' => 'Kadaluarsa',
                        'badge_color' => 'bg-red-100 text-red-800 border-red-200',
                        'icon' => 'event_busy',
                        'icon_color' => 'text-red-600 bg-red-100',
                        'barang' => $exp->nama_barang,
                        'qty' => "Batch " . (int) ltrim((string) $exp->batch_no, 'B'),
                        'meta' => "Lokasi: {$exp->lokasi_blok} · Exp: {$tgl}",
                        'message' => "Batch ini sudah melewati tanggal kadaluarsa ({$tgl}) dengan sisa stok {$exp->stok}.",
                        'time_ago' => Carbon::parse($exp->tanggal_kadaluarsa)->diffForHumans(),
                        'url' => "{$urlGudang}/gudang/{$exp->barang_id}",
                        'cta' => 'Cek Batch',
                    ];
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
                        'key' => "pemohon-{$mr->id}-" . md5((string) $mr->status),
                        'badge' => $mr->status,
                        'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'icon' => 'check_circle',
                        'icon_color' => 'text-emerald-600 bg-emerald-100',
                        'barang' => $namaBarang,
                        'qty' => $mr->jumlah . ' ' . $mr->satuan_diminta,
                        'meta' => $mr->jenis_barang === 'lapangan' ? 'Gudang Lapangan' : 'Laboratorium',
                        'message' => "Permintaan {$namaBarang} ({$mr->jumlah} {$mr->satuan_diminta}) saat ini berstatus: {$mr->status}.",
                        'time_ago' => Carbon::parse($mr->updated_at)->diffForHumans(),
                        'url' => "{$urlGudang}/permintaan",
                        'cta' => 'Lihat Permintaan',
                    ];
                }
            }
        }
    } catch (\Throwable $e) {}

    $notifKeys = array_values(array_map(fn($n) => $n['key'], $notifications));
    $storageKey = 'tsth2_read_notifs_' . ($user->id ?? 0);
@endphp

{{-- Notifikasi Dropdown Komponen Interaktif dengan Status Baca (Merah Belum Dibaca, Hilang Merah Jika Sudah Dibaca) --}}
<div class="relative"
     x-data="{
         notifOpen: false,
         storageKey: @js($storageKey),
         allKeys: @js($notifKeys),
         readKeys: [],
         init() {
             try {
                 const saved = JSON.parse(localStorage.getItem(this.storageKey) || '[]');
                 this.readKeys = Array.isArray(saved) ? saved.filter(k => this.allKeys.includes(k)) : [];
                 localStorage.setItem(this.storageKey, JSON.stringify(this.readKeys));
             } catch (e) {
                 this.readKeys = [];
             }
         },
         isUnread(key) {
             return !this.readKeys.includes(key);
         },
         unreadCount() {
             return this.allKeys.filter(k => !this.readKeys.includes(k)).length;
         },
         markRead(key) {
             if (!this.readKeys.includes(key)) {
                 this.readKeys.push(key);
                 try { localStorage.setItem(this.storageKey, JSON.stringify(this.readKeys)); } catch (e) {}
             }
         },
         markAllRead() {
             this.readKeys = [...this.allKeys];
             try { localStorage.setItem(this.storageKey, JSON.stringify(this.readKeys)); } catch (e) {}
         }
     }"
     @click.away="notifOpen = false">

    {{-- Tombol Lonceng --}}
    <button
        @click="notifOpen = !notifOpen"
        type="button"
        class="relative w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20"
        title="Buka Notifikasi"
        aria-label="Notifikasi"
    >
        <span class="material-symbols-rounded" style="font-size:20px;">notifications</span>
        <span x-show="unreadCount() > 0"
              x-text="unreadCount() > 9 ? '9+' : unreadCount()"
              style="display:none;"
              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-extrabold rounded-full flex items-center justify-center shadow-md">
        </span>
    </button>

    {{-- Dropdown Popover --}}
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
        {{-- Header Dropdown --}}
        <div class="px-5 py-3.5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-rounded text-primary text-xl">notifications_active</span>
                <h3 class="font-bold text-gray-900 text-sm">Notifikasi</h3>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="unreadCount() > 0">
                    <button type="button" @click="markAllRead()" class="text-[11px] font-bold text-primary hover:underline">
                        Tandai sudah dibaca
                    </button>
                </template>
                <span x-show="unreadCount() > 0"
                      style="display:none;"
                      class="text-[11px] font-extrabold bg-red-100 text-red-700 px-2 py-0.5 rounded-full">
                    <span x-text="unreadCount()"></span> Baru
                </span>
                <span x-show="unreadCount() === 0"
                      style="display:none;"
                      class="text-[11px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                    Sudah Dibaca
                </span>
            </div>
        </div>

        {{-- Daftar Notifikasi --}}
        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100 custom-scrollbar">
            @forelse($notifications as $n)
                <div @click="markRead(@js($n['key']))"
                     :class="isUnread(@js($n['key'])) ? 'bg-red-50/40 border-l-4 border-l-red-500' : 'bg-white'"
                     class="p-4 hover:bg-gray-50/80 transition-colors cursor-pointer">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg {{ $n['icon_color'] }} flex items-center justify-center shrink-0 mt-0.5 relative">
                            <span class="material-symbols-rounded" style="font-size:18px;">{{ $n['icon'] }}</span>
                            <span x-show="isUnread(@js($n['key']))"
                                  style="display:none;"
                                  class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded border {{ $n['badge_color'] }}">
                                    {{ $n['badge'] }}
                                </span>
                                <span class="text-[10px] text-gray-400 font-medium shrink-0">
                                    {{ $n['time_ago'] }}
                                </span>
                            </div>

                            <p class="text-xs font-bold text-gray-900 leading-snug">
                                {{ $n['barang'] }} <span class="text-gray-500 font-normal">({{ $n['qty'] }})</span>
                            </p>

                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $n['meta'] }}</p>

                            <p class="text-[11px] text-gray-600 mt-1 leading-relaxed bg-white/80 p-1.5 rounded-lg border border-gray-100">
                                {{ $n['message'] }}
                            </p>

                            <div class="mt-2 flex items-center justify-end">
                                <a href="{{ $n['url'] }}"
                                   @click="markRead(@js($n['key']))"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-gray-100 text-primary border border-gray-200 rounded-lg text-[10px] font-bold shadow-sm transition-all group">
                                    <span>{{ $n['cta'] }}</span>
                                    <span class="material-symbols-rounded text-xs group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-10 px-6 text-center text-gray-400">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                        <span class="material-symbols-rounded text-2xl">check_circle</span>
                    </div>
                    <p class="text-xs font-bold text-gray-700">Tidak Ada Peringatan</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Tidak ada permintaan tertunda, stok habis, maupun barang kadaluarsa.</p>
                </div>
            @endforelse
        </div>

        {{-- Footer Dropdown --}}
        <div class="p-2.5 border-t border-gray-100 bg-gray-50/50 text-center">
            <a href="{{ $urlGudang }}/permintaan" class="text-xs text-primary hover:text-primary-light font-bold flex items-center justify-center gap-1">
                <span>Buka Daftar Permintaan Barang</span>
                <span class="material-symbols-rounded text-sm">open_in_new</span>
            </a>
        </div>
    </div>
</div>
