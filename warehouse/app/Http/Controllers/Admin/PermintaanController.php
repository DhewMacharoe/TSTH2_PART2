<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermintaanBarang;
use App\Models\Barang;
use App\Models\BarangBatch;
use App\Models\SatuanBarang;
use App\Models\SatuanKonversi;
use App\Models\KategoriBarang;
use App\Services\AktivitasLogger;
use App\Services\StockFormatter;
use App\Models\AktivitasGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PermintaanController extends Controller
{
    // ─── INDEX ───────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']);
        }
        if ($user->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']);
        }

        // 1. Jadwal pengambilan terlewat → kembali ke Pending
        PermintaanBarang::where('status', PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN)
            ->whereNotNull('jadwal_pengambilan')
            ->where('jadwal_pengambilan', '<', now())
            ->each(function ($p) {
                $p->update([
                    'status'      => PermintaanBarang::STATUS_PENDING,
                    'pending_at'  => $p->pending_at ?? now(),
                    'catatan_pic' => ($p->catatan_pic ? $p->catatan_pic . "\n" : '') .
                        '[Sistem] Pengambilan melewati jadwal pada ' . $p->jadwal_pengambilan->format('d M Y H:i') . '. Status otomatis diubah menjadi Pending.',
                ]);
            });

        // 2. Pending >= 3 hari tanpa reschedule → dibatalkan
        PermintaanBarang::where('status', PermintaanBarang::STATUS_PENDING)
            ->where(function ($q) {
                $q->where('pending_at', '<=', now()->subDays(3))
                  ->orWhere(function ($sub) {
                      $sub->whereNull('pending_at')
                          ->where('updated_at', '<=', now()->subDays(3));
                  });
            })
            ->each(function ($p) {
                $p->update([
                    'status'        => PermintaanBarang::STATUS_DIBATALKAN,
                    'closed_at'     => now(),
                    'forum_ends_at' => now()->addDays(3),
                    'catatan_pic'   => ($p->catatan_pic ? $p->catatan_pic . "\n" : '') .
                        '[Sistem] Permintaan otomatis dibatalkan karena pending lebih dari 3 hari tanpa reschedule.',
                ]);
            });

        // 3. Query utama & filter role
        $selectedJenis = $request->query('jenis', 'all'); // 'all', 'lapangan', 'lab'

        $query = PermintaanBarang::with(['user', 'barang', 'pic', 'chats', 'approvedBy', 'rejectedBy'])
            ->orderBy('created_at', 'desc');

        // Isolasi data warehouse per PIC
        if ($user->role === 'pic_gudang') {
            $selectedJenis = 'lapangan';
            $query->where('jenis_barang', 'lapangan');
        } elseif ($user->role === 'pic_lab') {
            $selectedJenis = 'lab';
            $query->where('jenis_barang', 'lab');
        } else {
            if ($selectedJenis === 'lapangan') {
                $query->where('jenis_barang', 'lapangan');
            } elseif ($selectedJenis === 'lab') {
                $query->where('jenis_barang', 'lab');
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $matchingUserIds = \App\Models\User::where('name', 'like', "%{$s}%")->pluck('id');
            $query->where(function ($q) use ($s, $matchingUserIds) {
                $q->whereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$s}%")->orWhere('kode_barang', 'like', "%{$s}%"))
                  ->orWhereIn('user_id', $matchingUserIds)
                  ->orWhere('catatan', 'like', "%{$s}%");
            });
        }

        // Filter berdasarkan hak akses pemohon & PIC gudang/lab
        if (!in_array($user->role, ['pic_gudang', 'pic_lab', 'pimpinan'])) {
            $query->where('user_id', $user->id);
        }

        $permintaans = $query->paginate(15)->withQueryString();
        $satuans     = SatuanBarang::orderBy('nama_satuan')->get();

        // 4. Statistik ringkas
        $statsBase = PermintaanBarang::query();
        if ($user->role === 'pic_gudang') {
            $statsBase->where('jenis_barang', 'lapangan');
        } elseif ($user->role === 'pic_lab') {
            $statsBase->where('jenis_barang', 'lab');
        } elseif ($user->role !== 'pimpinan') {
            $statsBase->where('user_id', $user->id);
        }

        $statCounts = [
            'Menunggu Approval'     => (clone $statsBase)->where('status', PermintaanBarang::STATUS_MENUNGGU_APPROVAL)->count(),
            'Menunggu Pengambilan'  => (clone $statsBase)->where('status', PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN)->count(),
            'Barang Diambil'        => (clone $statsBase)->where('status', PermintaanBarang::STATUS_BARANG_DIAMBIL)->count(),
            'Selesai'               => (clone $statsBase)->whereIn('status', [PermintaanBarang::STATUS_SELESAI, PermintaanBarang::STATUS_BARANG_DIKEMBALIKAN])->count(),
            'total_lapangan'        => (clone $statsBase)->where('jenis_barang', 'lapangan')->count(),
            'total_lab'             => (clone $statsBase)->where('jenis_barang', 'lab')->count(),
        ];

        $kategoriList = collect(['Pupuk', 'Bahan Kimia', 'Alat Budidaya', 'Bibit Tanaman', 'Lainnya'])
            ->merge(KategoriBarang::pluck('nama_kategori'))
            ->merge(SatuanBarang::distinct()->pluck('kategori'))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $kondisiByKategori = [];
        $satuanByKategori  = [];
        $konversiGraphs    = [];
        foreach ($kategoriList as $kat) {
            $kondisiByKategori[$kat] = SatuanBarang::kondisiByKategori($kat);
            $satuanByKategori[$kat]  = SatuanBarang::forKategori($kat)->orderBy('nama_satuan')->pluck('nama_satuan')->map(fn($s) => strtolower(trim($s)))->unique()->values()->toArray();
            $konversiGraphs[$kat]    = SatuanKonversi::getGraph($kat);
        }

        return view('permintaan.index', compact('permintaans', 'satuans', 'kondisiByKategori', 'satuanByKategori', 'konversiGraphs', 'statCounts', 'selectedJenis'));
    }

    // ─── CREATE FORM ─────────────────────────────────────────────────────────
    public function create(Request $request)
    {
        if (!Auth::user()->isRequester()) {
            return redirect()->route('permintaan.index')->with('error', 'Akun manajerial operasional (PIC / Web Admin) tidak dapat membuat permintaan barang.');
        }

        $selectedJenis = $request->query('jenis', 'all'); // 'all', 'lapangan', 'lab'

        $barangsQuery = Barang::with('batches')->orderBy('nama_barang');
        if ($selectedJenis === 'lapangan') {
            $barangsQuery->where('jenis_barang', 'lapangan');
        } elseif ($selectedJenis === 'lab') {
            $barangsQuery->where('jenis_barang', 'lab');
        }
        $barangs = $barangsQuery->get();

        $satuans    = SatuanBarang::orderBy('nama_satuan')->get();
        $allKondisi = SatuanBarang::kondisiByKategori(null);

        $selectedBarangId  = null;
        $targetBatchNumber = null;
        $requestedKode     = null;

        if ($request->filled('kode')) {
            $requestedKode = trim($request->kode);
            $parts    = explode('-', $requestedKode);
            $baseKode = $parts[0] ?? $requestedKode;
            if (isset($parts[1]) && is_numeric($parts[1])) {
                $targetBatchNumber = (int) $parts[1];
            }
            $matched = $barangs->firstWhere('kode_barang', $baseKode)
                    ?? $barangs->firstWhere('kode_barang', $requestedKode);
            if ($matched) {
                $selectedBarangId = $matched->id;
            }
        } elseif ($request->filled('barang_id')) {
            $selectedBarangId = (int) $request->barang_id;
        }

        $kategoriList = collect(['Pupuk', 'Bahan Kimia', 'Alat Budidaya', 'Bibit Tanaman', 'Lainnya'])
            ->merge(KategoriBarang::pluck('nama_kategori'))
            ->merge(SatuanBarang::distinct()->pluck('kategori'))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $satuanByKategori  = [];
        $kondisiByKategori = [];
        $konversiGraphs    = [];
        foreach ($kategoriList as $kat) {
            $satuanByKategori[$kat]  = SatuanBarang::forKategori($kat)->orderBy('nama_satuan')->pluck('nama_satuan')->toArray();
            $kondisiByKategori[$kat] = SatuanBarang::kondisiByKategori($kat);
            $konversiGraphs[$kat]    = SatuanKonversi::getGraph($kat);
        }

        return view('permintaan.create', compact(
            'barangs', 'satuans', 'allKondisi',
            'satuanByKategori', 'kondisiByKategori', 'konversiGraphs',
            'selectedBarangId', 'targetBatchNumber', 'requestedKode', 'selectedJenis'
        ));
    }

    // ─── STORE ───────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        if (!Auth::user()->isRequester()) {
            return redirect()->route('permintaan.index')->with('error', 'Akun manajerial operasional (PIC / Web Admin) tidak dapat membuat permintaan barang.');
        }

        $parsedJumlah = StockFormatter::parseNumberInput($request->input('jumlah'));
        if ($parsedJumlah !== null) {
            $request->merge(['jumlah' => $parsedJumlah]);
        }

        $request->validate([
            'barang_id'      => 'required|exists:barangs,id',
            'jumlah'         => 'required|numeric|gt:0',
            'satuan_diminta' => 'required|string|max:50',
            'catatan'        => 'nullable|string|max:1000',
        ]);

        $requestedQty    = round((float) $request->jumlah, 12);
        $requestedSatuan = strtolower(trim((string) $request->satuan_diminta));

        PermintaanBarang::ensureTrackingSchema();
        AktivitasGudang::ensureLedgerSchema();

        $result = DB::transaction(function () use ($request, $requestedQty, $requestedSatuan) {
            $barang = Barang::where('id', $request->barang_id)->lockForUpdate()->firstOrFail();
            $batches = BarangBatch::with('barang')
                ->where('barang_id', $barang->id)
                ->lockForUpdate()
                ->get();

            $totalStok = 0.0;
            foreach ($batches as $batch) {
                $totalStok += $batch->getAvailableStokBySatuan($requestedSatuan);
            }

            // Kurangi stok yang sudah disetujui & siap diambil permintaan lain agar tidak over-book
            $committed = 0.0;
            $pendingPickups = PermintaanBarang::where('barang_id', $barang->id)
                ->where('status', PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN)
                ->lockForUpdate()
                ->get();
            foreach ($pendingPickups as $pending) {
                $mult = SatuanKonversi::getMultiplier($barang->kategori, $pending->satuan_diminta, $requestedSatuan);
                if ($mult !== null && $mult > 0) {
                    $committed += (float) $pending->jumlah * $mult;
                }
            }

            $netAvailable = round(max(0.0, $totalStok - $committed), 12);

            if ($requestedQty > $netAvailable + 1e-12) {
                return [
                    'error' => true,
                    'message' => 'Jumlah permintaan (' . StockFormatter::formatDecimal($requestedQty) . ' ' . strtoupper($requestedSatuan) . ') melebihi stok layak pakai yang tersedia (' . StockFormatter::formatDecimal($netAvailable) . ' ' . strtoupper($requestedSatuan) . ').',
                ];
            }

            $targetApproval = ($barang->jenis_barang === 'lab') ? 'pic_lab' : 'pic_gudang';
            $targetLabel    = ($barang->jenis_barang === 'lab') ? 'PIC Laboratorium (Riset & Inovasi)' : 'PIC Gudang (General Affair)';

            $permintaan = PermintaanBarang::create([
                'user_id'         => Auth::id(),
                'barang_id'       => $request->barang_id,
                'jenis_barang'    => $barang->jenis_barang ?? 'lapangan',
                'jumlah'          => $requestedQty,
                'satuan_diminta'  => $requestedSatuan,
                'catatan'         => $request->catatan,
                'status'          => PermintaanBarang::STATUS_MENUNGGU_APPROVAL,
                'target_approval' => $targetApproval,
            ]);

            $qtyLabel = StockFormatter::formatDecimal($requestedQty);
            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'ajukan',
                "Permintaan #{$permintaan->id}: {$qtyLabel} " . strtoupper($requestedSatuan) . " {$barang->nama_barang} diajukan oleh " . Auth::user()->name . ". Menunggu persetujuan {$targetLabel}.",
                AktivitasGudang::MUTASI_NETRAL,
                $barang->id,
                $barang->nama_barang,
                $requestedQty,
                $requestedSatuan,
                $barang->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return [
                'error'       => false,
                'targetLabel' => $targetLabel,
            ];
        });

        if ($result['error']) {
            return back()->withInput()->withErrors(['jumlah' => $result['message']]);
        }

        return redirect()->route('permintaan.index')
            ->with('success', "Permintaan berhasil diajukan. Menunggu persetujuan langsung dari {$result['targetLabel']}.");
    }

    // ─── Forwarding ke controller khusus ─────────────────────────────────────
    public function updateStatus(Request $request, $id)
    {
        return app(PermintaanStatusController::class)->updateStatus($request, $id);
    }

    public function getChat($id)
    {
        return app(PermintaanChatController::class)->getChat($id);
    }

    public function storeChat(Request $request, $id)
    {
        return app(PermintaanChatController::class)->storeChat($request, $id);
    }
}
