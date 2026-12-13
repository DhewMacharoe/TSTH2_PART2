<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangBatch;
use App\Models\KategoriBarang;
use App\Models\PermintaanBarang;
use App\Models\SatuanBarang;
use App\Models\AktivitasGudang;
use App\Services\StockFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DasborController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']);
        }
        if ($user->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']);
        }

        // Jika bukan PIC Lab atau PIC Gudang, arahkan ke daftar barang (lihat stok & ajukan permintaan)
        if (!$user->isPicLab() && !$user->isPicGudang()) {
            return redirect()->route('gudang');
        }

        // Statistik operasional gudang per role PIC (Lab / Gudang)
        $stats = [
            'total_barang'    => 0,
            'total_kategori'  => 0,
            'active_batches'  => 0,
            'stock_by_unit'   => [],
            'pending_request' => 0,
            'total_satuan'    => 0,
            'urgent_items'    => 0,
        ];

        $jenisScope = $user->isPicLab() ? 'lab' : ($user->isPicGudang() ? 'lapangan' : null);

        if ($jenisScope !== null) {
            $stats['total_barang']    = Barang::where('jenis_barang', $jenisScope)->count();
            $stats['total_kategori']  = KategoriBarang::where('jenis_barang', $jenisScope)->count();
            $stats['pending_request'] = PermintaanBarang::where('jenis_barang', $jenisScope)
                ->whereIn('status', ['Menunggu Approval', 'Menunggu Pengambilan', 'Menunggu Verifikasi Pengembalian', 'Pending (Jadwal Ulang)'])
                ->count();
            $stats['total_satuan']    = SatuanBarang::where('jenis_barang', $jenisScope)->count();

            $scopedBatches = BarangBatch::with('barang')
                ->whereHas('barang', fn($q) => $q->where('jenis_barang', $jenisScope))
                ->get();

            // Hanya hitung barang yang benar-benar habis total atau memiliki batch kadaluarsa aktif (tidak spam batch nol)
            $expiredBatchesCount = $scopedBatches->filter(function ($batch) {
                return (float) ($batch->stok ?? 0) > 1e-7
                    && $batch->tanggal_kadaluarsa
                    && $batch->tanggal_kadaluarsa->lt(now()->startOfDay());
            })->count();
            $outOfStockBarangsCount = $scopedBatches
                ->groupBy('barang_id')
                ->filter(fn($grp) => $grp->sum(fn($b) => (float) ($b->stok ?? 0)) <= 1e-7)
                ->count();
            $stats['urgent_items'] = $expiredBatchesCount + $outOfStockBarangsCount;

            $stockByUnit = [];
            $activeBatches = 0;
            foreach ($scopedBatches as $batch) {
                if ((float) ($batch->stok ?? 0) <= 0) {
                    continue;
                }
                $activeBatches++;
                $info = StockFormatter::formatBatch($batch);
                foreach (($info['grouped'] ?? []) as $unitKey => $qty) {
                    $unitLabel = StockFormatter::formatSatuanName($unitKey);
                    $stockByUnit[$unitLabel] = ($stockByUnit[$unitLabel] ?? 0) + (float) $qty;
                }
            }
            arsort($stockByUnit);
            $stats['active_batches'] = $activeBatches;
            $stats['stock_by_unit']  = $stockByUnit;

            $keywordActivity = $jenisScope === 'lab' ? '%lab%' : '%gudang%';
            $recentPermintaan = PermintaanBarang::with(['user', 'barang'])
                ->where('jenis_barang', $jenisScope)
                ->latest()
                ->take(5)
                ->get();
            $recentActivities = AktivitasGudang::whereHas('barang', fn($q) => $q->where('jenis_barang', $jenisScope))
                ->orWhere('keterangan', 'like', $keywordActivity)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $stats['total_barang']    = Barang::count();
            $stats['total_kategori']  = KategoriBarang::count();
            $stats['pending_request'] = PermintaanBarang::where('status', 'Menunggu Approval')->count();
            $stats['total_satuan']    = SatuanBarang::count();

            $allBatches = BarangBatch::with('barang')->where('stok', '>', 0)->get();
            $stockByUnit = [];
            foreach ($allBatches as $batch) {
                $info = StockFormatter::formatBatch($batch);
                foreach (($info['grouped'] ?? []) as $unitKey => $qty) {
                    $unitLabel = StockFormatter::formatSatuanName($unitKey);
                    $stockByUnit[$unitLabel] = ($stockByUnit[$unitLabel] ?? 0) + (float) $qty;
                }
            }
            arsort($stockByUnit);
            $stats['active_batches'] = $allBatches->count();
            $stats['stock_by_unit']  = $stockByUnit;

            $recentPermintaan = PermintaanBarang::with(['user', 'barang'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
            $recentActivities = AktivitasGudang::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        // Statistik Logbook & Aktivitas Karyawan (dari database bersama tsth2_redesign)
        $logbookStats = [
            'total_logbook'          => 0,
            'logbook_bulan_ini'      => 0,
            'pending_review'         => 0,
            'total_task'             => 0,
            'task_selesai'           => 0,
            'task_berjalan'          => 0,
            'avg_planning'           => 0,
            'avg_aktual'             => 0,
            'lebih_cepat'            => 0,
            'sesuai_rencana'         => 0,
            'tertinggal'             => 0,
            'total_karyawan'         => 0,
        ];
        $recentLogbooks = collect();

        try {
            $isLeader = in_array($user->role, ['pimpinan', 'kepala_departemen', 'kepala_divisi', 'web_admin', 'admin']);

            if (Schema::hasTable('logbooks')) {
                if ($isLeader) {
                    $logbookStats['total_logbook']     = DB::table('logbooks')->count();
                    $logbookStats['logbook_bulan_ini'] = DB::table('logbooks')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();
                    $logbookStats['pending_review']    = DB::table('logbooks')
                        ->whereIn('status', ['pending', 'submitted', 'Menunggu Review'])
                        ->count();

                    $recentLogbooks = DB::table('logbooks')
                        ->latest('created_at')
                        ->take(5)
                        ->get();

                    if ($recentLogbooks->isNotEmpty() && Schema::connection('mysql_auth')->hasTable('users')) {
                        $userNames = DB::connection('mysql_auth')
                            ->table('users')
                            ->whereIn('id', $recentLogbooks->pluck('user_id')->filter()->unique())
                            ->pluck('name', 'id');

                        $recentLogbooks->transform(function ($row) use ($userNames) {
                            $row->user_name = $userNames[$row->user_id] ?? null;
                            return $row;
                        });
                    }
                } else {
                    $logbookStats['total_logbook']     = DB::table('logbooks')->where('user_id', $user->id)->count();
                    $logbookStats['logbook_bulan_ini'] = DB::table('logbooks')
                        ->where('user_id', $user->id)
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();
                    $logbookStats['pending_review']    = DB::table('logbooks')
                        ->where('user_id', $user->id)
                        ->whereIn('status', ['pending', 'submitted', 'Menunggu Review'])
                        ->count();

                    $recentLogbooks = DB::table('logbooks')
                        ->where('user_id', $user->id)
                        ->latest('created_at')
                        ->take(5)
                        ->get();
                }
            }

            if (Schema::hasTable('tasks')) {
                $taskQuery = DB::table('tasks');
                if (!$isLeader) {
                    $taskQuery->where('assigned_to', $user->id);
                }

                $tasks = $taskQuery->get();
                $logbookStats['total_task']    = $tasks->count();
                $logbookStats['task_selesai']  = $tasks->where('status', 'completed')->count();
                $logbookStats['task_berjalan'] = $tasks->whereIn('status', ['in_progress', 'pending'])->count();

                if ($tasks->count() > 0) {
                    $logbookStats['avg_planning'] = round($tasks->avg('target_progress') ?? 0);
                    $logbookStats['avg_aktual']   = round($tasks->avg('reported_progress') ?? 0);

                    foreach ($tasks as $t) {
                        $target = (float) ($t->target_progress ?? 0);
                        $actual = (float) ($t->reported_progress ?? 0);
                        if ($actual > $target) {
                            $logbookStats['lebih_cepat']++;
                        } elseif ($target > 0 && $actual == $target) {
                            $logbookStats['sesuai_rencana']++;
                        } elseif ($actual < $target) {
                            $logbookStats['tertinggal']++;
                        }
                    }
                }
            }

            if (Schema::connection('mysql_auth')->hasTable('users')) {
                $logbookStats['total_karyawan'] = DB::connection('mysql_auth')->table('users')
                    ->whereIn('role', ['employee', 'karyawan', 'agronom', 'kepala_divisi', 'kepala_departemen'])
                    ->count();
            }
        } catch (\Exception $e) {
            // Abaikan jika tabel logbook belum siap atau error query
        }

        return view('dasbor', compact('user', 'stats', 'recentPermintaan', 'recentActivities', 'logbookStats', 'recentLogbooks'));
    }

    public function logbook(Request $request)
    {
        if ($request->query('fallback')) {
            return view('catatan.index');
        }

        $urlLogbook = rtrim(config('app.url_logbook', env('URL_LOGBOOK', 'http://localhost:8001')), '/');
        return redirect()->away($urlLogbook . '/dashboard');
    }
}
