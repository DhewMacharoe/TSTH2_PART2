<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\BirthdayNotification;
use App\Notifications\WorkAnniversaryNotification;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class UnifiedNotificationService
{
    private static bool $schemaReady = false;
    private static bool $legacySynced = false;
    private static array $diagErrors = [];

    /**
     * Pastikan seluruh tabel sinkronisasi notifikasi tersedia di mysql_auth
     * dan sinkronkan notifikasi lama (mysql.notifications) ke mysql_auth sekali saja.
     */
    public static function ensureAuthNotificationSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        try {
            $conn = DB::connection('mysql_auth');
            if ($conn->transactionLevel() > 0) {
                return;
            }

            $schema = Schema::connection('mysql_auth');

            if (!$schema->hasTable('notifications')) {
                $schema->create('notifications', function (Blueprint $table) {
                    $table->uuid('id')->primary();
                    $table->string('type');
                    $table->morphs('notifiable');
                    $table->text('data');
                    $table->timestamp('read_at')->nullable();
                    $table->timestamps();
                });
            }

            if (!$schema->hasTable('portal_notification_reads')) {
                $schema->create('portal_notification_reads', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->index();
                    $table->string('notif_key', 150);
                    $table->timestamp('read_at')->nullable();
                    $table->timestamps();
                    $table->unique(['user_id', 'notif_key'], 'portal_notif_reads_user_key_unique');
                });
            }

            if (!$schema->hasTable('shared_warehouse_requests')) {
                $schema->create('shared_warehouse_requests', function (Blueprint $table) {
                    $table->unsignedBigInteger('id')->primary();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('pemohon_name')->nullable();
                    $table->unsignedBigInteger('barang_id')->nullable();
                    $table->string('nama_barang')->nullable();
                    $table->string('jenis_barang', 40)->nullable();
                    $table->decimal('jumlah', 28, 12)->default(0);
                    $table->string('satuan_diminta', 50)->nullable();
                    $table->string('status', 80)->index();
                    $table->timestamp('req_created_at')->nullable();
                    $table->timestamp('req_updated_at')->nullable();
                    $table->timestamp('synced_at')->nullable();
                });
            }

            if (!$schema->hasTable('shared_warehouse_stock_summary')) {
                $schema->create('shared_warehouse_stock_summary', function (Blueprint $table) {
                    $table->string('jenis_barang', 40)->primary();
                    $table->unsignedInteger('habis_count')->default(0);
                    $table->unsignedInteger('expired_count')->default(0);
                    $table->timestamp('synced_at')->nullable();
                });
            }

            if (
                $schema->hasTable('notifications') &&
                $schema->hasTable('portal_notification_reads') &&
                $schema->hasTable('shared_warehouse_requests') &&
                $schema->hasTable('shared_warehouse_stock_summary')
            ) {
                self::$schemaReady = true;
            }
            self::syncLegacyMysqlNotifications();
        } catch (\Throwable $e) {
            self::$diagErrors[] = 'schema:' . $e->getMessage();
        }
    }

    /**
     * Salin notifikasi historis dari database lokal (logbook mysql.notifications) ke mysql_auth
     * agar notif lama akun yang sama langsung terlihat dan tersinkron di portal lain.
     */
    private static function syncLegacyMysqlNotifications(): void
    {
        if (self::$legacySynced) {
            return;
        }

        try {
            $localDb = (string) config('database.connections.mysql.database', '');
            $authDb  = (string) config('database.connections.mysql_auth.database', '');
            if ($localDb !== '' && $localDb === $authDb) {
                self::$legacySynced = true;
                return;
            }

            if (!Schema::connection('mysql')->hasTable('notifications')) {
                self::$legacySynced = true;
                return;
            }

            if (!Schema::connection('mysql_auth')->hasTable('notifications')) {
                return;
            }

            $rows = DB::connection('mysql')
                ->table('notifications')
                ->orderByDesc('created_at')
                ->limit(250)
                ->get();

            if ($rows->isNotEmpty()) {
                $payload = [];
                $readIds = [];
                foreach ($rows as $row) {
                    $payload[] = [
                        'id'              => $row->id,
                        'type'            => $row->type,
                        'notifiable_type' => $row->notifiable_type,
                        'notifiable_id'   => $row->notifiable_id,
                        'data'            => $row->data,
                        'read_at'         => $row->read_at,
                        'created_at'      => $row->created_at,
                        'updated_at'      => $row->updated_at,
                    ];
                    if ($row->read_at !== null) {
                        $readIds[$row->id] = $row->read_at;
                    }
                }

                DB::connection('mysql_auth')->table('notifications')->insertOrIgnore($payload);

                if (!empty($readIds)) {
                    $now = now();
                    DB::connection('mysql_auth')
                        ->table('notifications')
                        ->whereIn('id', array_keys($readIds))
                        ->whereNull('read_at')
                        ->update(['read_at' => $now]);
                }
            }

            self::$legacySynced = true;
            return;
        } catch (\Throwable $e) {
            self::$diagErrors[] = 'legacy:' . $e->getMessage();
        }
    }

    /**
     * Sinkronkan daftar permintaan aktif & ringkasan stok dari database Warehouse ke mysql_auth
     * supaya portal Logbook dan Pengunjung selalu menerima notif yang identik.
     */
    public static function syncWarehouseAlertsToAuth(bool $force = false): void
    {
        try {
            self::ensureAuthNotificationSchema();

            if (DB::connection('mysql_auth')->transactionLevel() > 0 || DB::connection('mysql')->transactionLevel() > 0) {
                return;
            }

            if (!Schema::connection('mysql')->hasTable('permintaan_barangs')) {
                return;
            }

            if (!$force) {
                $lastSynced = DB::connection('mysql_auth')->table('shared_warehouse_stock_summary')->max('synced_at')
                    ?? DB::connection('mysql_auth')->table('shared_warehouse_requests')->max('synced_at');
                if ($lastSynced && Carbon::parse($lastSynced)->gt(now()->subSeconds(10))) {
                    return;
                }
            }

            $activeStatuses = [
                'Menunggu Approval',
                'Menunggu Pengambilan',
                'Pending (Jadwal Ulang)',
                'Disetujui',
                'Barang Diambil',
            ];

            $query = DB::connection('mysql')->table('permintaan_barangs');
            if (Schema::connection('mysql')->hasTable('barangs')) {
                $query->leftJoin('barangs', 'permintaan_barangs.barang_id', '=', 'barangs.id')
                    ->select('permintaan_barangs.*', 'barangs.nama_barang');
            } else {
                $query->select('permintaan_barangs.*', DB::raw('NULL as nama_barang'));
            }

            $rows = $query
                ->whereIn('permintaan_barangs.status', $activeStatuses)
                ->orderByDesc('permintaan_barangs.updated_at')
                ->limit(200)
                ->get();

            $userNames = User::whereIn('id', $rows->pluck('user_id')->filter()->unique())
                ->pluck('name', 'id');

            $now = now();
            $upsertRows = [];
            $activeIds = [];

            foreach ($rows as $row) {
                $activeIds[] = (int) $row->id;
                $upsertRows[] = [
                    'id'             => (int) $row->id,
                    'user_id'        => $row->user_id ? (int) $row->user_id : null,
                    'pemohon_name'   => $userNames[$row->user_id] ?? 'Karyawan',
                    'barang_id'      => $row->barang_id ? (int) $row->barang_id : null,
                    'nama_barang'    => $row->nama_barang ?? ('Barang #' . $row->barang_id),
                    'jenis_barang'   => $row->jenis_barang ?? 'lapangan',
                    'jumlah'         => (float) ($row->jumlah ?? 0),
                    'satuan_diminta' => $row->satuan_diminta ?? 'unit',
                    'status'         => (string) $row->status,
                    'req_created_at' => $row->created_at,
                    'req_updated_at' => $row->updated_at,
                    'synced_at'      => $now,
                ];
            }

            if (!empty($upsertRows)) {
                DB::connection('mysql_auth')
                    ->table('shared_warehouse_requests')
                    ->upsert(
                        $upsertRows,
                        ['id'],
                        ['user_id', 'pemohon_name', 'barang_id', 'nama_barang', 'jenis_barang', 'jumlah', 'satuan_diminta', 'status', 'req_created_at', 'req_updated_at', 'synced_at']
                    );
                DB::connection('mysql_auth')
                    ->table('shared_warehouse_requests')
                    ->whereNotIn('id', $activeIds)
                    ->delete();
            } else {
                DB::connection('mysql_auth')->table('shared_warehouse_requests')->delete();
            }

            if (Schema::connection('mysql')->hasTable('barangs') && Schema::connection('mysql')->hasTable('barang_batches')) {
                $summaryUpserts = [];
                foreach (['lapangan', 'lab'] as $jenis) {
                    $habisCount = DB::connection('mysql')
                        ->table('barangs')
                        ->leftJoin('barang_batches', 'barangs.id', '=', 'barang_batches.barang_id')
                        ->where('barangs.jenis_barang', $jenis)
                        ->select('barangs.id')
                        ->groupBy('barangs.id')
                        ->havingRaw('COALESCE(SUM(barang_batches.stok), 0) <= 0')
                        ->get()
                        ->count();

                    $expiredCount = DB::connection('mysql')
                        ->table('barang_batches')
                        ->join('barangs', 'barang_batches.barang_id', '=', 'barangs.id')
                        ->where('barangs.jenis_barang', $jenis)
                        ->where('barang_batches.stok', '>', 0)
                        ->whereNotNull('barang_batches.tanggal_kadaluarsa')
                        ->whereDate('barang_batches.tanggal_kadaluarsa', '<', now()->toDateString())
                        ->count();

                    $summaryUpserts[] = [
                        'jenis_barang'  => $jenis,
                        'habis_count'   => $habisCount,
                        'expired_count' => $expiredCount,
                        'synced_at'     => $now,
                    ];
                }

                DB::connection('mysql_auth')
                    ->table('shared_warehouse_stock_summary')
                    ->upsert($summaryUpserts, ['jenis_barang'], ['habis_count', 'expired_count', 'synced_at']);
            }
        } catch (\Throwable $e) {
        }
    }

    /**
     * Kembalikan ringkasan lengkap & status terbaca untuk akun yang sedang login,
     * identik di portal Logbook, Warehouse, maupun Pengunjung.
     */
    public static function getSummaryForUser(?User $user, bool $dispatchDaily = true): array
    {
        if (!$user) {
            return [
                'total_unread'           => 0,
                'unread_db_count'        => 0,
                'unread_warehouse_count' => 0,
                'db_notifications'       => [],
                'warehouse_items'        => [],
                'read_keys'              => [],
            ];
        }

        self::ensureAuthNotificationSchema();

        if ($dispatchDaily) {
            self::dispatchDailyCelebrationsThrottled();
        }

        if (Schema::connection('mysql')->hasTable('permintaan_barangs')) {
            self::syncWarehouseAlertsToAuth(false);
        }

        $dbNotifications = self::fetchDbNotifications($user);
        $warehouseItems  = self::fetchWarehouseNotifications($user);
        $readKeys        = self::fetchReadKeys($user);

        $unreadWarehouse = 0;
        foreach ($warehouseItems as &$item) {
            $isRead = in_array($item['key'], $readKeys, true);
            $item['is_read'] = $isRead;
            if (!$isRead) {
                $unreadWarehouse++;
            }
        }
        unset($item);

        $unreadDb = count($dbNotifications);

        return [
            'total_unread'           => $unreadDb + $unreadWarehouse,
            'unread_db_count'        => $unreadDb,
            'unread_warehouse_count' => $unreadWarehouse,
            'db_notifications'       => $dbNotifications,
            'warehouse_items'        => $warehouseItems,
            'read_keys'              => $readKeys,
            'diag'                   => self::collectDiagnostics($user),
        ];
    }

    private static function collectDiagnostics(User $user): array
    {
        $authUnread = null;
        $authTotal  = null;
        $localUnread = null;

        try {
            $authTotal = DB::connection('mysql_auth')
                ->table('notifications')
                ->where('notifiable_id', $user->id)
                ->count();
            $authUnread = DB::connection('mysql_auth')
                ->table('notifications')
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->count();
        } catch (\Throwable $e) {
            self::$diagErrors[] = 'diag_auth:' . $e->getMessage();
        }

        try {
            if (Schema::connection('mysql')->hasTable('notifications')) {
                $localUnread = DB::connection('mysql')
                    ->table('notifications')
                    ->where('notifiable_id', $user->id)
                    ->whereNull('read_at')
                    ->count();
            }
        } catch (\Throwable $e) {
        }

        return [
            'user_id'      => $user->id,
            'auth_db'      => (string) config('database.connections.mysql_auth.database', ''),
            'local_db'     => (string) config('database.connections.mysql.database', ''),
            'auth_total'   => $authTotal,
            'auth_unread'  => $authUnread,
            'local_unread' => $localUnread,
            'errors'       => array_values(array_unique(self::$diagErrors)),
        ];
    }

    private static function dispatchDailyCelebrationsThrottled(): void
    {
        try {
            $today = Carbon::today('Asia/Jakarta')->toDateString();
            if (app()->bound('session') && session()->get('_tsth2_daily_celebration_date') === $today) {
                return;
            }
            BirthdayNotificationService::checkAndDispatchTodayBirthdays();
            WorkAnniversaryNotificationService::checkAndDispatchTodayAnniversaries();
            if (app()->bound('session')) {
                session()->put('_tsth2_daily_celebration_date', $today);
            }
        } catch (\Throwable $e) {
        }
    }

    private static function fetchDbNotifications(User $user): array
    {
        $items = [];
        try {
            $rows = DB::connection('mysql_auth')
                ->table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->orderByDesc('created_at')
                ->limit(20)
                ->get();

            $empIds = [];
            foreach ($rows as $row) {
                $d = is_string($row->data) ? json_decode($row->data, true) : (array) $row->data;
                if (!empty($d['employee_id'])) {
                    $empIds[] = (int) $d['employee_id'];
                }
            }
            $empUsers = collect();
            if (!empty($empIds)) {
                try {
                    $empUsers = User::whereIn('id', array_values(array_unique($empIds)))->get()->keyBy('id');
                } catch (\Throwable $e) {
                    self::$diagErrors[] = 'emp_users:' . $e->getMessage();
                }
            }

            foreach ($rows as $row) {
                $data = is_string($row->data) ? json_decode($row->data, true) : (array) $row->data;
                if (!is_array($data)) {
                    $data = [];
                }

                $isAnniv = ($row->type === WorkAnniversaryNotification::class) || (($data['type'] ?? '') === 'work_anniversary');
                $kind    = $isAnniv ? 'anniversary' : 'birthday';
                $empId   = (int) ($data['employee_id'] ?? 0);
                $empName = $data['employee_name'] ?? 'Karyawan';
                $empDept = $data['employee_department'] ?? '';
                $empDiv  = $data['employee_division'] ?? '';
                $greeting = $data['message'] ?? '';
                $years   = (int) ($data['years_worked'] ?? 1);
                $dateStr = $isAnniv ? ($data['join_date'] ?? '') : ($data['birth_date'] ?? '');

                $photoUrl = null;
                try {
                    if ($empId > 0 && $empUsers->has($empId)) {
                        $photoUrl = $empUsers->get($empId)->profile_photo_url;
                    }
                    if (!$photoUrl && !empty($data['employee_photo'])) {
                        $rawPhoto = ltrim((string) $data['employee_photo'], '/');
                        if (str_starts_with($rawPhoto, 'http://') || str_starts_with($rawPhoto, 'https://')) {
                            $photoUrl = $rawPhoto;
                        } elseif ($empId > 0) {
                            $photoUrl = TsthUrl::pengunjung('/user-avatar/' . $empId);
                        }
                    }
                } catch (\Throwable $e) {
                    $photoUrl = null;
                }

                $createdAt = Carbon::parse($row->created_at);
                $items[] = [
                    'id'          => (string) $row->id,
                    'kind'        => $kind,
                    'badge'       => $isAnniv ? "Masa Kerja {$years} Tahun" : 'Ulang Tahun',
                    'badge_color' => $isAnniv ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-emerald-100 text-[#054439] border-emerald-200',
                    'title'       => $isAnniv ? "Selamat! {$years} Tahun Bersama TSTH2" : "Selamat Ulang Tahun, {$empName}!",
                    'headline'    => $empName,
                    'meta'        => $isAnniv
                        ? ($dateStr ? "Bergabung sejak: {$dateStr}" : ($empDiv ?: $empDept))
                        : ($empDiv ?: $empDept),
                    'greeting'    => $greeting,
                    'short_text'  => Str::limit($greeting, 110),
                    'photo'       => $photoUrl,
                    'modal_title' => $isAnniv ? 'Apresiasi Masa Kerja Karyawan' : 'Ulang Tahun Karyawan',
                    'department'  => $empDept,
                    'division'    => $empDiv,
                    'birth_date'  => $isAnniv ? ($dateStr ? "Bergabung: {$dateStr}" : '') : $dateStr,
                    'time_ago'    => $createdAt->diffForHumans(),
                ];
            }
        } catch (\Throwable $e) {
            self::$diagErrors[] = 'fetch_db:' . $e->getMessage();
        }

        return $items;
    }

    private static function fetchWarehouseNotifications(User $user): array
    {
        $notifications = [];
        $urlGudang = self::warehouseTargetUrl('/permintaan');
        $urlStok   = self::warehouseTargetUrl('/gudang');

        try {
            $hasLocalTable = Schema::connection('mysql')->hasTable('permintaan_barangs');

            if ($hasLocalTable) {
                $query = DB::connection('mysql')->table('permintaan_barangs');
                if (Schema::connection('mysql')->hasTable('barangs')) {
                    $query->leftJoin('barangs', 'permintaan_barangs.barang_id', '=', 'barangs.id')
                        ->select('permintaan_barangs.*', 'barangs.nama_barang');
                } else {
                    $query->select('permintaan_barangs.*', DB::raw('NULL as nama_barang'));
                }

                $pending = (clone $query)
                    ->where('permintaan_barangs.status', 'Menunggu Approval')
                    ->orderByDesc('permintaan_barangs.created_at')
                    ->get();

                $pemohonNames = User::whereIn('id', $pending->pluck('user_id')->filter()->unique())
                    ->pluck('name', 'id');

                $myRequests = (clone $query)
                    ->where('permintaan_barangs.user_id', $user->id)
                    ->whereIn('permintaan_barangs.status', ['Menunggu Pengambilan', 'Pending (Jadwal Ulang)', 'Disetujui', 'Barang Diambil'])
                    ->orderByDesc('permintaan_barangs.updated_at')
                    ->limit(5)
                    ->get();

                $stockSummaries = self::computeLocalStockSummary();
            } else {
                $pending = DB::connection('mysql_auth')
                    ->table('shared_warehouse_requests')
                    ->where('status', 'Menunggu Approval')
                    ->orderByDesc('req_created_at')
                    ->get();

                $pemohonNames = collect();
                foreach ($pending as $row) {
                    if ($row->user_id && !empty($row->pemohon_name)) {
                        $pemohonNames[$row->user_id] = $row->pemohon_name;
                    }
                }

                $myRequests = DB::connection('mysql_auth')
                    ->table('shared_warehouse_requests')
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['Menunggu Pengambilan', 'Pending (Jadwal Ulang)', 'Disetujui', 'Barang Diambil'])
                    ->orderByDesc('req_updated_at')
                    ->limit(5)
                    ->get();

                $stockSummaries = DB::connection('mysql_auth')
                    ->table('shared_warehouse_stock_summary')
                    ->get()
                    ->keyBy('jenis_barang');
            }

            $userDivName  = self::resolveDivisionName($user);
            $userDeptName = self::resolveDepartmentName($user);

            foreach ($pending as $p) {
                $createdRaw = $p->created_at ?? $p->req_created_at ?? now();
                $createdAt  = Carbon::parse($createdRaw);
                $hours      = $createdAt->diffInHours(now());
                $days       = $createdAt->diffInDays(now());
                $isGA       = ($p->jenis_barang === 'lapangan');
                $isRdI      = ($p->jenis_barang === 'lab');

                $namaBarang = $p->nama_barang ?? ('Barang #' . $p->barang_id);
                $pemohon    = $p->pemohon_name ?? ($pemohonNames[$p->user_id] ?? 'Karyawan');
                $qty        = self::formatQty((float) $p->jumlah) . ' ' . $p->satuan_diminta;
                $deptLabel  = $isGA ? 'Gudang GA' : 'Lab RdI';

                if ($hours >= 168) {
                    $shouldAdd = false;
                    if (in_array($user->role, ['pimpinan', 'web_admin', 'admin'], true)) {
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
                            'key'         => "permintaan-kadep-{$p->id}",
                            'badge'       => 'Eskalasi Kadep (>7 Hari)',
                            'badge_color' => 'bg-red-100 text-red-800 border-red-200',
                            'icon'        => 'warning',
                            'icon_color'  => 'text-red-600 bg-red-100',
                            'barang'      => $namaBarang,
                            'qty'         => $qty,
                            'meta'        => "Pemohon: {$pemohon} · {$deptLabel}",
                            'message'     => "Permintaan belum ditangani tim selama {$days} hari.",
                            'time_ago'    => $createdAt->diffForHumans(),
                            'url'         => $urlGudang,
                            'cta'         => 'Tinjau Permintaan',
                        ];
                    }
                } elseif ($hours >= 72) {
                    $shouldAdd = false;
                    $targetKadiv = $isGA ? 'Divisi Administrasi (GA)' : 'Divisi Genomic (RdI)';

                    if (in_array($user->role, ['pimpinan', 'web_admin', 'admin'], true)) {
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
                            'key'         => "permintaan-kadiv-{$p->id}",
                            'badge'       => 'Perhatian Kadiv (>3 Hari)',
                            'badge_color' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'icon'        => 'schedule',
                            'icon_color'  => 'text-amber-600 bg-amber-100',
                            'barang'      => $namaBarang,
                            'qty'         => $qty,
                            'meta'        => "Pemohon: {$pemohon} · {$deptLabel}",
                            'message'     => "Permintaan belum ditangani PIC selama {$days} hari ({$targetKadiv}).",
                            'time_ago'    => $createdAt->diffForHumans(),
                            'url'         => $urlGudang,
                            'cta'         => 'Tinjau Permintaan',
                        ];
                    }
                } elseif ($hours >= 24) {
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $notifications[] = [
                            'key'         => "permintaan-pic-{$p->id}",
                            'badge'       => 'Perlu Tindakan PIC (>24 Jam)',
                            'badge_color' => 'bg-orange-100 text-orange-800 border-orange-200',
                            'icon'        => 'pending_actions',
                            'icon_color'  => 'text-orange-600 bg-orange-100',
                            'barang'      => $namaBarang,
                            'qty'         => $qty,
                            'meta'        => "Pemohon: {$pemohon} · {$deptLabel}",
                            'message'     => 'Permintaan menunggu persetujuan Anda sejak lebih dari 24 jam lalu.',
                            'time_ago'    => $createdAt->diffForHumans(),
                            'url'         => $urlGudang,
                            'cta'         => 'Tinjau Permintaan',
                        ];
                    }
                } else {
                    if (($isGA && $user->role === 'pic_gudang') || ($isRdI && $user->role === 'pic_lab') || $user->role === 'web_admin') {
                        $notifications[] = [
                            'key'         => "permintaan-baru-{$p->id}",
                            'badge'       => 'Permintaan Baru',
                            'badge_color' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'icon'        => 'inbox',
                            'icon_color'  => 'text-blue-600 bg-blue-100',
                            'barang'      => $namaBarang,
                            'qty'         => $qty,
                            'meta'        => "Pemohon: {$pemohon} · {$deptLabel}",
                            'message'     => 'Permintaan baru menunggu tindakan dari Anda.',
                            'time_ago'    => $createdAt->diffForHumans(),
                            'url'         => $urlGudang,
                            'cta'         => 'Tinjau Permintaan',
                        ];
                    }
                }
            }

            if (in_array($user->role, ['pic_gudang', 'pic_lab', 'web_admin'], true)) {
                $habisCount   = 0;
                $expiredCount = 0;
                $scopes = $user->role === 'pic_gudang' ? ['lapangan'] : ($user->role === 'pic_lab' ? ['lab'] : ['lapangan', 'lab']);
                foreach ($scopes as $scope) {
                    if (isset($stockSummaries[$scope])) {
                        $habisCount   += (int) $stockSummaries[$scope]->habis_count;
                        $expiredCount += (int) $stockSummaries[$scope]->expired_count;
                    }
                }

                if ($habisCount > 0 || $expiredCount > 0) {
                    $parts = [];
                    if ($habisCount > 0) {
                        $parts[] = "{$habisCount} barang habis";
                    }
                    if ($expiredCount > 0) {
                        $parts[] = "{$expiredCount} batch kadaluarsa";
                    }
                    $scopeKey = $user->role === 'pic_gudang' ? 'lapangan' : ($user->role === 'pic_lab' ? 'lab' : 'all');

                    $notifications[] = [
                        'key'         => "ringkasan-stok-{$scopeKey}-{$habisCount}-{$expiredCount}",
                        'badge'       => 'Info Stok',
                        'badge_color' => 'bg-gray-100 text-gray-700 border-gray-200',
                        'icon'        => 'inventory_2',
                        'icon_color'  => 'text-gray-600 bg-gray-100',
                        'barang'      => 'Ringkasan Kondisi Stok',
                        'qty'         => implode(', ', $parts),
                        'meta'        => $user->role === 'pic_lab' ? 'Lab RdI' : ($user->role === 'pic_gudang' ? 'Gudang GA' : 'Semua Gudang'),
                        'message'     => 'Tersedia catatan stok habis / kadaluarsa untuk diperiksa secara berkala.',
                        'time_ago'    => 'Ringkasan',
                        'url'         => $urlStok,
                        'cta'         => 'Cek Gudang',
                    ];
                }
            }

            if (!in_array($user->role, ['pic_gudang', 'pic_lab', 'pimpinan', 'kepala_departemen', 'kepala_divisi', 'web_admin', 'admin'], true)) {
                foreach ($myRequests as $mr) {
                    $namaBarang = $mr->nama_barang ?? ('Barang #' . $mr->barang_id);
                    $qtyText    = self::formatQty((float) $mr->jumlah) . ' ' . $mr->satuan_diminta;
                    $updatedRaw = $mr->updated_at ?? $mr->req_updated_at ?? now();

                    $notifications[] = [
                        'key'         => "pemohon-{$mr->id}-" . md5((string) $mr->status),
                        'badge'       => $mr->status,
                        'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'icon'        => 'check_circle',
                        'icon_color'  => 'text-emerald-600 bg-emerald-100',
                        'barang'      => $namaBarang,
                        'qty'         => $qtyText,
                        'meta'        => $mr->jenis_barang === 'lapangan' ? 'Gudang Lapangan' : 'Laboratorium',
                        'message'     => "Permintaan {$namaBarang} ({$qtyText}) saat ini berstatus: {$mr->status}.",
                        'time_ago'    => Carbon::parse($updatedRaw)->diffForHumans(),
                        'url'         => $urlGudang,
                        'cta'         => 'Lihat Permintaan',
                    ];
                }
            }
        } catch (\Throwable $e) {
        }

        return $notifications;
    }

    private static function computeLocalStockSummary()
    {
        if (!Schema::connection('mysql')->hasTable('barangs') || !Schema::connection('mysql')->hasTable('barang_batches')) {
            return collect();
        }

        $result = [];
        foreach (['lapangan', 'lab'] as $jenis) {
            $habisCount = DB::connection('mysql')
                ->table('barangs')
                ->leftJoin('barang_batches', 'barangs.id', '=', 'barang_batches.barang_id')
                ->where('barangs.jenis_barang', $jenis)
                ->select('barangs.id')
                ->groupBy('barangs.id')
                ->havingRaw('COALESCE(SUM(barang_batches.stok), 0) <= 0')
                ->get()
                ->count();

            $expiredCount = DB::connection('mysql')
                ->table('barang_batches')
                ->join('barangs', 'barang_batches.barang_id', '=', 'barangs.id')
                ->where('barangs.jenis_barang', $jenis)
                ->where('barang_batches.stok', '>', 0)
                ->whereNotNull('barang_batches.tanggal_kadaluarsa')
                ->whereDate('barang_batches.tanggal_kadaluarsa', '<', now()->toDateString())
                ->count();

            $result[$jenis] = (object) [
                'jenis_barang'  => $jenis,
                'habis_count'   => $habisCount,
                'expired_count' => $expiredCount,
            ];
        }

        return collect($result);
    }

    private static function fetchReadKeys(User $user): array
    {
        try {
            return DB::connection('mysql_auth')
                ->table('portal_notification_reads')
                ->where('user_id', $user->id)
                ->pluck('notif_key')
                ->map(fn ($k) => (string) $k)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function markDbNotificationRead(User $user, string $id): void
    {
        self::ensureAuthNotificationSchema();
        $now = now();

        DB::connection('mysql_auth')
            ->table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => $now, 'updated_at' => $now]);

        try {
            if (Schema::connection('mysql')->hasTable('notifications')) {
                DB::connection('mysql')
                    ->table('notifications')
                    ->where('id', $id)
                    ->where('notifiable_id', $user->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => $now, 'updated_at' => $now]);
            }
        } catch (\Throwable $e) {
        }
    }

    public static function markKeyRead(User $user, string $key): void
    {
        $cleanKey = substr(trim($key), 0, 150);
        if ($cleanKey === '') {
            return;
        }

        self::ensureAuthNotificationSchema();
        $now = now();

        DB::connection('mysql_auth')
            ->table('portal_notification_reads')
            ->upsert(
                [
                    [
                        'user_id'    => $user->id,
                        'notif_key'  => $cleanKey,
                        'read_at'    => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ],
                ['user_id', 'notif_key'],
                ['read_at', 'updated_at']
            );
    }

    public static function markAllRead(User $user): void
    {
        self::ensureAuthNotificationSchema();
        $now = now();

        DB::connection('mysql_auth')
            ->table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => $now, 'updated_at' => $now]);

        try {
            if (Schema::connection('mysql')->hasTable('notifications')) {
                DB::connection('mysql')
                    ->table('notifications')
                    ->where('notifiable_id', $user->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => $now, 'updated_at' => $now]);
            }
        } catch (\Throwable $e) {
        }

        $items = self::fetchWarehouseNotifications($user);
        if (!empty($items)) {
            $rows = [];
            foreach ($items as $item) {
                $rows[] = [
                    'user_id'    => $user->id,
                    'notif_key'  => substr((string) $item['key'], 0, 150),
                    'read_at'    => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::connection('mysql_auth')
                ->table('portal_notification_reads')
                ->upsert($rows, ['user_id', 'notif_key'], ['read_at', 'updated_at']);
        }
    }

    /**
     * Hitung jumlah pending sidebar menu "Permintaan Barang" secara konsisten di semua portal.
     */
    public static function getWarehousePendingBadgeCount(?User $user): int
    {
        if (!$user) {
            return 0;
        }

        try {
            self::ensureAuthNotificationSchema();
            $useLocal = Schema::connection('mysql')->hasTable('permintaan_barangs');
            $conn  = $useLocal ? 'mysql' : 'mysql_auth';
            $table = $useLocal ? 'permintaan_barangs' : 'shared_warehouse_requests';

            if (!Schema::connection($conn)->hasTable($table)) {
                return 0;
            }

            if ($user->role === 'pimpinan') {
                return (int) DB::connection($conn)->table($table)->where('status', 'Menunggu Approval')->count();
            }
            if ($user->role === 'pic_gudang') {
                return (int) DB::connection($conn)->table($table)
                    ->where('jenis_barang', 'lapangan')
                    ->whereIn('status', ['Menunggu Approval', 'Menunggu Pengambilan', 'Menunggu Verifikasi Pengembalian', 'Pending (Jadwal Ulang)'])
                    ->count();
            }
            if ($user->role === 'pic_lab') {
                return (int) DB::connection($conn)->table($table)
                    ->where('jenis_barang', 'lab')
                    ->whereIn('status', ['Menunggu Approval', 'Menunggu Pengambilan', 'Menunggu Verifikasi Pengembalian', 'Pending (Jadwal Ulang)'])
                    ->count();
            }

            return (int) DB::connection($conn)->table($table)
                ->where('user_id', $user->id)
                ->whereIn('status', ['Menunggu Pengambilan', 'Pending (Jadwal Ulang)'])
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private static function warehouseTargetUrl(string $path): string
    {
        if (\Illuminate\Support\Facades\Route::has('permintaan.index') && Schema::connection('mysql')->hasTable('permintaan_barangs')) {
            return url($path);
        }
        if (\Illuminate\Support\Facades\Route::has('sso.jump')) {
            return route('sso.jump', ['portal' => 'warehouse', 'target' => $path]);
        }

        return TsthUrl::gudang($path);
    }

    private static function resolveDivisionName(User $user): string
    {
        if (!empty($user->division_id) && Schema::connection('mysql')->hasTable('divisions')) {
            $div = DB::connection('mysql')->table('divisions')->where('id', $user->division_id)->first();
            if ($div) {
                return strtolower((string) $div->name);
            }
        }
        return strtolower((string) ($user->divisi ?? $user->division ?? ''));
    }

    private static function resolveDepartmentName(User $user): string
    {
        if (!empty($user->department_id) && Schema::connection('mysql')->hasTable('departments')) {
            $dept = DB::connection('mysql')->table('departments')->where('id', $user->department_id)->first();
            if ($dept) {
                return strtolower((string) $dept->name);
            }
        }
        return '';
    }

    private static function formatQty(float $num): string
    {
        if (abs($num - round($num)) < 1e-10) {
            return number_format($num, 0, ',', '.');
        }
        $formatted = rtrim(rtrim(number_format($num, 6, ',', '.'), '0'), ',');
        return $formatted !== '' ? $formatted : '0';
    }
}
