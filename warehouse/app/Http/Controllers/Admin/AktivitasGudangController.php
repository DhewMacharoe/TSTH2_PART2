<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasGudang;
use App\Models\Barang;
use App\Services\StockFormatter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AktivitasGudangController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()?->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']);
        }
        if (auth()->user()?->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']);
        }

        AktivitasGudang::ensureLedgerSchema();

        $mode = $request->query('mode', 'mutasi');
        if (!in_array($mode, ['mutasi', 'administrasi', 'semua'], true)) {
            $mode = 'mutasi';
        }

        // Terapkan shortcut periode bila dipilih
        $this->resolveDatePreset($request);

        $query = $this->buildFilteredQuery($request, $mode);
        $aktivitas = $query->paginate(50)->withQueryString();

        $today = Carbon::today();
        $todayStatsRow = AktivitasGudang::whereDate('created_at', $today)
            ->selectRaw("
                COUNT(*) as total_hari_ini,
                SUM(CASE WHEN tipe_mutasi = ? THEN 1 ELSE 0 END) as masuk_hari_ini,
                SUM(CASE WHEN tipe_mutasi = ? THEN 1 ELSE 0 END) as keluar_hari_ini
            ", [AktivitasGudang::MUTASI_MASUK, AktivitasGudang::MUTASI_KELUAR])
            ->first();

        $globalCounts = AktivitasGudang::selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN tipe_mutasi = ? THEN 1 ELSE 0 END) as masuk_all,
                SUM(CASE WHEN tipe_mutasi = ? THEN 1 ELSE 0 END) as keluar_all,
                SUM(CASE WHEN tipe_mutasi = ? THEN 1 ELSE 0 END) as netral_all
            ", [
                AktivitasGudang::MUTASI_MASUK,
                AktivitasGudang::MUTASI_KELUAR,
                AktivitasGudang::MUTASI_NETRAL,
            ])
            ->first();

        $stats = [
            'total'          => (int) ($globalCounts->total_all ?? 0),
            'masuk'          => (int) ($globalCounts->masuk_all ?? 0),
            'keluar'         => (int) ($globalCounts->keluar_all ?? 0),
            'netral'         => (int) ($globalCounts->netral_all ?? 0),
            'total_hari_ini' => (int) ($todayStatsRow->total_hari_ini ?? 0),
            'masuk_hari_ini' => (int) ($todayStatsRow->masuk_hari_ini ?? 0),
            'keluar_hari_ini'=> (int) ($todayStatsRow->keluar_hari_ini ?? 0),
            'mutasi_total'   => (int) (($globalCounts->masuk_all ?? 0) + ($globalCounts->keluar_all ?? 0)),
        ];

        $barangList = Barang::select('id', 'kode_barang', 'nama_barang', 'merk', 'jenis_barang')
            ->orderBy('nama_barang')
            ->orderBy('kode_barang')
            ->get();

        $selectedBarang = $request->filled('barang_id')
            ? $barangList->firstWhere('id', (int) $request->barang_id)
            : null;

        return view('gudang.aktivitas', compact('aktivitas', 'stats', 'mode', 'barangList', 'selectedBarang'));
    }

    public function export(Request $request): StreamedResponse
    {
        AktivitasGudang::ensureLedgerSchema();

        $mode = $request->query('mode', 'mutasi');
        if (!in_array($mode, ['mutasi', 'administrasi', 'semua'], true)) {
            $mode = 'mutasi';
        }

        $this->resolveDatePreset($request);
        $query = $this->buildFilteredQuery($request, $mode);

        $filename = 'Buku_Besar_Gudang_TSTH2_' . now()->format('Ymd_His') . '.csv';

        $response = new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter & pemisah dengan bersih
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Waktu',
                'Referensi',
                'Kode Barang',
                'Nama Barang',
                'Batch',
                'Tipe Mutasi',
                'Aksi',
                'Jumlah Mutasi',
                'Satuan',
                'Stok Sebelum',
                'Stok Sesudah',
                'Pelaku',
                'Role',
                'Keterangan',
            ]);

            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    $kode   = $row->kode_barang ?? $row->barang?->kode_barang ?? '-';
                    $mutasi = match ($row->tipe_mutasi) {
                        AktivitasGudang::MUTASI_MASUK  => 'MASUK (+)',
                        AktivitasGudang::MUTASI_KELUAR => 'KELUAR (-)',
                        default                        => 'INFO / ADMIN',
                    };
                    $qtyText = $row->jumlah !== null && (float) $row->jumlah > 0
                        ? ($row->tipe_mutasi === AktivitasGudang::MUTASI_MASUK ? '+' : ($row->tipe_mutasi === AktivitasGudang::MUTASI_KELUAR ? '-' : ''))
                            . StockFormatter::formatDecimal((float) $row->jumlah)
                        : '0';

                    fputcsv($handle, [
                        $row->created_at?->format('Y-m-d H:i:s') ?? '-',
                        $row->referensi ?? '-',
                        $kode,
                        $row->nama_barang ?? '-',
                        $row->batch_no ?? '-',
                        $mutasi,
                        $row->aksi_label,
                        $qtyText,
                        strtoupper((string) ($row->satuan ?? '-')),
                        $row->stok_sebelum !== null ? StockFormatter::formatDecimal((float) $row->stok_sebelum) : '-',
                        $row->stok_sesudah !== null ? StockFormatter::formatDecimal((float) $row->stok_sesudah) : '-',
                        $row->user_name ?? 'Sistem',
                        $row->user_role ?? '-',
                        $row->keterangan ?? '-',
                    ]);
                }
            });

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }

    private function resolveDatePreset(Request $request): void
    {
        $preset = $request->query('periode');
        if ($preset === 'hari_ini' && !$request->filled('tanggal_dari') && !$request->filled('tanggal_sampai')) {
            $today = Carbon::today()->toDateString();
            $request->merge(['tanggal_dari' => $today, 'tanggal_sampai' => $today]);
        } elseif ($preset === '7_hari' && !$request->filled('tanggal_dari') && !$request->filled('tanggal_sampai')) {
            $request->merge([
                'tanggal_dari'   => Carbon::today()->subDays(6)->toDateString(),
                'tanggal_sampai' => Carbon::today()->toDateString(),
            ]);
        } elseif ($preset === 'bulan_ini' && !$request->filled('tanggal_dari') && !$request->filled('tanggal_sampai')) {
            $request->merge([
                'tanggal_dari'   => Carbon::today()->startOfMonth()->toDateString(),
                'tanggal_sampai' => Carbon::today()->toDateString(),
            ]);
        }
    }

    private function buildFilteredQuery(Request $request, string $mode): Builder
    {
        $supported = AktivitasGudang::supportedLedgerColumns();

        $query = AktivitasGudang::with(['user', 'barang'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc');

        // Mode utama: memisahkan mutasi fisik (+/-) dari catatan administratif
        if ($mode === 'mutasi') {
            $query->whereIn('tipe_mutasi', [
                AktivitasGudang::MUTASI_MASUK,
                AktivitasGudang::MUTASI_KELUAR,
            ]);
        } elseif ($mode === 'administrasi') {
            $query->where('tipe_mutasi', AktivitasGudang::MUTASI_NETRAL);
        }

        if ($request->filled('barang_id')) {
            $query->where('barang_id', (int) $request->barang_id);
        }

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        if ($request->filled('tipe_mutasi')) {
            $query->where('tipe_mutasi', $request->tipe_mutasi);
        }

        if ($request->filled('jenis_barang') && in_array($request->jenis_barang, ['lapangan', 'lab'], true)) {
            $jenis = $request->jenis_barang;
            $query->whereHas('barang', fn ($b) => $b->where('jenis_barang', $jenis));
        }

        if ($request->filled('search')) {
            $s = ltrim(trim((string) $request->search), '#');
            $query->where(function ($q) use ($s, $supported) {
                $q->where('keterangan', 'like', "%{$s}%")
                  ->orWhere('user_name', 'like', "%{$s}%")
                  ->orWhere('nama_barang', 'like', "%{$s}%")
                  ->orWhereHas('barang', fn ($b) => $b->where('kode_barang', 'like', "%{$s}%"));

                if (!empty($supported['kode_barang'])) {
                    $q->orWhere('kode_barang', 'like', "%{$s}%");
                }
                if (!empty($supported['batch_no'])) {
                    $q->orWhere('batch_no', 'like', "%{$s}%");
                }
                if (!empty($supported['referensi'])) {
                    $q->orWhere('referensi', 'like', "%{$s}%");
                }
            });
        }

        // Gunakan range timestamp langsung agar MySQL memakai composite index pada created_at
        if ($request->filled('tanggal_dari')) {
            try {
                $from = Carbon::parse($request->tanggal_dari)->startOfDay();
                $query->where('created_at', '>=', $from);
            } catch (\Throwable $e) {
            }
        }

        if ($request->filled('tanggal_sampai')) {
            try {
                $to = Carbon::parse($request->tanggal_sampai)->endOfDay();
                $query->where('created_at', '<=', $to);
            } catch (\Throwable $e) {
            }
        }

        return $query;
    }
}
