<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangBatch;
use App\Models\LokasiBarang;
use App\Models\SatuanBarang;
use App\Models\AktivitasGudang;
use App\Services\AktivitasLogger;
use App\Services\FilebaseStorage;
use App\Services\WarehouseExportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GudangController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']);
        }
        if ($user->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']);
        }

        // Scope otomatis per role PIC warehouse
        if ($user->role === 'pic_gudang') {
            $selectedJenis = 'lapangan';
        } elseif ($user->role === 'pic_lab') {
            $selectedJenis = 'lab';
        } else {
            $selectedJenis = $request->query('jenis', 'all'); // 'all', 'lapangan', 'lab'
        }

        $sort = $request->query('sort', 'terbaru');
        if (!in_array($sort, ['terbaru', 'nama', 'stok_terkecil'], true)) {
            $sort = 'terbaru';
        }

        $allBarangs = Barang::with(['batches', 'creator', 'updater'])->get();
        $query = Barang::with(['batches', 'creator', 'updater'])
            ->withMax('aktivitas as last_aktivitas_at', 'created_at');

        if ($selectedJenis === 'lapangan') {
            $query->where('jenis_barang', 'lapangan');
        } elseif ($selectedJenis === 'lab') {
            $query->where('jenis_barang', 'lab');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('nama_barang', 'like', "%{$s}%")
                  ->orWhere('kode_barang', 'like', "%{$s}%")
                  ->orWhere('merk', 'like', "%{$s}%")
                  ->orWhere('lokasi_blok', 'like', "%{$s}%");
            });
        }

        if ($sort === 'nama') {
            $query->orderBy('nama_barang');
        } elseif ($sort === 'stok_terkecil') {
            $query->withSum('batches as total_stok_raw', 'stok')
                  ->orderByRaw('COALESCE(total_stok_raw, 0) ASC')
                  ->orderBy('nama_barang');
        } else {
            // Default: barang yang paling baru bertransaksi / diupdate tampil paling atas
            $query->orderByDesc(DB::raw('COALESCE(last_aktivitas_at, updated_at, created_at)'))
                  ->orderByDesc('id');
        }

        $barangsPaginated = $query->paginate(20)->withQueryString();

        // Ambil transaksi terakhir (semua jenis aktivitas) + 2 mutasi fisik (+/-) terbaru per barang_id
        $paginatedIds = $barangsPaginated->getCollection()->pluck('id')->all();
        $mutasiByBarang = collect();
        $latestTxByBarang = collect();
        if (!empty($paginatedIds)) {
            $mutasiByBarang = AktivitasGudang::whereIn('barang_id', $paginatedIds)
                ->whereIn('tipe_mutasi', [AktivitasGudang::MUTASI_MASUK, AktivitasGudang::MUTASI_KELUAR])
                ->where('jumlah', '>', 0)
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->groupBy('barang_id')
                ->map(fn($rows) => $rows->take(2));

            $latestTxByBarang = AktivitasGudang::whereIn('barang_id', $paginatedIds)
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->unique('barang_id')
                ->keyBy('barang_id');
        }

        // Statistik keseluruhan & per jenis
        $totalBarang          = $allBarangs->sum(fn($b) => $b->batches->sum('stok'));
        $totalBarangLapangan  = $allBarangs->where('jenis_barang', 'lapangan')->sum(fn($b) => $b->batches->sum('stok'));
        $totalBarangLab       = $allBarangs->where('jenis_barang', 'lab')->sum(fn($b) => $b->batches->sum('stok'));
        $countItemsLapangan   = $allBarangs->where('jenis_barang', 'lapangan')->count();
        $countItemsLab        = $allBarangs->where('jenis_barang', 'lab')->count();

        $scopedBarangs = ($selectedJenis === 'all')
            ? $allBarangs
            : $allBarangs->where('jenis_barang', $selectedJenis);

        $totalKategori = ($selectedJenis === 'all')
            ? \App\Models\KategoriBarang::count()
            : \App\Models\KategoriBarang::where('jenis_barang', $selectedJenis)->count();

        $totalSatuanLapangan = SatuanBarang::where('jenis_barang', 'lapangan')->count();
        $totalSatuanLab      = SatuanBarang::where('jenis_barang', 'lab')->count();

        $barangsByCategory = $scopedBarangs->groupBy('kategori')->map(fn($items) => $items->sum(fn($b) => $b->batches->sum('stok')));
        $barangsByBlock    = $scopedBarangs->groupBy('lokasi_blok')->map(fn($items) => $items->sum(fn($b) => $b->batches->sum('stok')));

        $kategoriListQuery = ($selectedJenis === 'all')
            ? \App\Models\KategoriBarang::orderBy('nama_kategori')
            : \App\Models\KategoriBarang::where('jenis_barang', $selectedJenis)->orderBy('nama_kategori');
        $kategoriModels = $kategoriListQuery->get();
        $kategoriList   = $kategoriModels->pluck('nama_kategori')->unique();

        $lokasiListQuery = ($selectedJenis === 'all')
            ? LokasiBarang::orderBy('nama_lokasi')
            : LokasiBarang::where('jenis_barang', $selectedJenis)->orderBy('nama_lokasi');
        $lokasiModels = $lokasiListQuery->get();

        $satuanByKategori = [];
        foreach ($kategoriList as $kat) {
            $satuanByKategori[$kat] = SatuanBarang::forKategori($kat)->orderBy('nama_satuan')->pluck('nama_satuan')->toArray();
        }

        return view('gudang.gudang', compact(
            'allBarangs', 'barangsPaginated', 'mutasiByBarang', 'latestTxByBarang', 'sort',
            'totalBarang', 'totalKategori',
            'totalBarangLapangan', 'totalBarangLab', 'countItemsLapangan', 'countItemsLab',
            'totalSatuanLapangan', 'totalSatuanLab',
            'barangsByCategory', 'barangsByBlock', 'kategoriModels', 'lokasiModels', 'satuanByKategori', 'selectedJenis'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $queryBarangs = Barang::with('batches')->orderBy('nama_barang');

        if ($user->role === 'pic_gudang') {
            $queryBarangs->where('jenis_barang', 'lapangan');
            $kategoriList = \App\Models\KategoriBarang::lapangan()->orderBy('nama_kategori')->pluck('nama_kategori');
            $lokasiList   = LokasiBarang::lapangan()->orderBy('nama_lokasi')->pluck('nama_lokasi');
        } elseif ($user->role === 'pic_lab') {
            $queryBarangs->where('jenis_barang', 'lab');
            $kategoriList = \App\Models\KategoriBarang::lab()->orderBy('nama_kategori')->pluck('nama_kategori');
            $lokasiList   = LokasiBarang::lab()->orderBy('nama_lokasi')->pluck('nama_lokasi');
        } else {
            $kategoriList = \App\Models\KategoriBarang::orderBy('nama_kategori')->pluck('nama_kategori')->unique();
            $lokasiList   = LokasiBarang::orderBy('nama_lokasi')->pluck('nama_lokasi')->unique();
        }

        if ($kategoriList->isEmpty()) {
            $kategoriList = collect(['Pupuk', 'Bahan Kimia', 'Alat Budidaya', 'Bibit Tanaman', 'Reagen & Larutan', 'Lainnya']);
        }

        $existingBarangs = $queryBarangs->get();

        $satuanByKategori  = [];
        $kondisiByKategori = [];
        foreach ($kategoriList as $kat) {
            $satuanByKategori[$kat]  = SatuanBarang::forKategori($kat)->orderBy('nama_satuan')->pluck('nama_satuan')->toArray();
            $kondisiByKategori[$kat] = SatuanBarang::kondisiByKategori($kat);
        }

        return view('gudang.gudang_create', compact('existingBarangs', 'satuanByKategori', 'kondisiByKategori', 'lokasiList'));
    }

    public function store(Request $request)
    {
        if ($request->filled('stok_jumlah') && is_array($request->stok_jumlah)) {
            $normalizedStok = [];
            foreach ($request->stok_jumlah as $k => $v) {
                $normalizedStok[$k] = \App\Services\StockFormatter::parseNumberInput($v) ?? $v;
            }
            $request->merge(['stok_jumlah' => $normalizedStok]);
        }

        $validated = $request->validate([
            'nama_barang' => [
                'required', 'string', 'max:255',
                Rule::unique('barangs')->where(fn($query) => empty($request->merk) ? $query->whereNull('merk') : $query->where('merk', $request->merk))
            ],
            'merk'               => 'nullable|string|max:255',
            'jenis_barang'       => 'required|in:lapangan,lab',
            'kategori'           => 'required|string|max:100',
            'lokasi_blok'        => 'required|string|max:100',
            'gambar'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_kedatangan' => 'nullable|date',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_kedatangan',
            'stok_jumlah'        => 'required|array',
            'stok_jumlah.*'      => 'required|numeric|gt:0',
            'stok_satuan'        => 'required|array',
            'stok_satuan.*'      => 'required|string',
            'stok_kondisi'       => 'required|array',
            'stok_kondisi.*'     => 'required|string',
        ], [
            'nama_barang.unique' => 'Barang dengan nama ini sudah terdaftar di sistem. Silakan cari barang tersebut dan gunakan fitur "Restock" untuk menambah stok.'
        ]);

        $barangData = $validated;
        unset($barangData['tanggal_kedatangan'], $barangData['tanggal_kadaluarsa'], $barangData['stok_jumlah'], $barangData['stok_satuan'], $barangData['stok_kondisi']);

        // Kunci jenis_barang sesuai wewenang PIC sebelum upload gambar
        $user = Auth::user();
        if ($user->role === 'pic_gudang') {
            $barangData['jenis_barang'] = 'lapangan';
        } elseif ($user->role === 'pic_lab') {
            $barangData['jenis_barang'] = 'lab';
        }

        if ($request->hasFile('gambar')) {
            $barangData['gambar'] = FilebaseStorage::upload(
                $request->file('gambar'),
                $this->gudangImageFolder($barangData['jenis_barang'])
            );
        }

        $barangData['kode_barang'] = Barang::generateKodeBarang($barangData['kategori'], $barangData['lokasi_blok']);

        $barangData['created_by'] = Auth::id();
        $barangData['updated_by'] = Auth::id();

        $barang = Barang::create($barangData);

        $totalStok = 0.0;
        if ($request->tanggal_kedatangan && !empty($request->stok_jumlah)) {
            $stokDetail  = [];
            $stokJumlah  = $request->input('stok_jumlah', []);
            $stokSatuan  = $request->input('stok_satuan', []);
            $stokKondisi = $request->input('stok_kondisi', []);

            for ($i = 0; $i < count($stokJumlah); $i++) {
                $qtyVal = round((float) $stokJumlah[$i], 12);
                $stokDetail[] = [
                    'kondisi' => $stokKondisi[$i] ?? '-',
                    'satuan'  => $stokSatuan[$i] ?? '-',
                    'stok'    => $qtyVal
                ];
                $totalStok += $qtyVal;
            }
            $totalStok = round($totalStok, 12);

            BarangBatch::create([
                'barang_id'          => $barang->id,
                'batch_no'           => BarangBatch::nextBatchNo($barang->id),
                'created_by'         => Auth::id(),
                'tanggal_kedatangan' => $request->tanggal_kedatangan,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
                'stok'               => $totalStok,
                'stok_detail'        => $stokDetail
            ]);
        }

        $totalQtyFormatted = \App\Services\StockFormatter::formatDecimal($totalStok);
        $satuanUtama = $request->input('stok_satuan.0');

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_BARANG,
            'tambah',
            "Barang baru '{$barang->nama_barang}' [{$barang->jenis_label}] (Kode: {$barang->kode_barang}) ditambahkan oleh " . Auth::user()->name . " (" . Auth::user()->role_label . ") sebanyak {$totalQtyFormatted} " . strtoupper((string) $satuanUtama) . ".",
            $totalStok > 0 ? AktivitasGudang::MUTASI_MASUK : AktivitasGudang::MUTASI_NETRAL,
            $barang->id,
            $barang->nama_barang,
            $totalStok,
            $satuanUtama,
            $barang->kode_barang,
            $totalStok > 0 ? '#001' : null,
            0.0,
            $totalStok > 0 ? $barang->calculateTotalStokInUnit($satuanUtama) : 0.0,
            'Barang Baru'
        );

        return redirect()->route('gudang')->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $user = Auth::user();
        if ($user->role === 'pic_gudang' && $barang->jenis_barang === 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengelola barang laboratorium.');
        }
        if ($user->role === 'pic_lab' && $barang->jenis_barang !== 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengelola barang gudang general/lapangan.');
        }

        $jenis = $barang->jenis_barang ?? 'lapangan';
        $kategoriList = \App\Models\KategoriBarang::where('jenis_barang', $jenis)->orderBy('nama_kategori')->pluck('nama_kategori');
        if ($kategoriList->isEmpty()) {
            $kategoriList = $jenis === 'lab'
                ? collect(['Bahan Kimia', 'Reagen & Larutan', 'Alat Gelas & Plastik Lab', 'Instrumen Lab', 'Bahan Habis Pakai Lab', 'Lainnya'])
                : collect(['Pupuk', 'Alat Budidaya', 'Bibit Tanaman', 'Lainnya']);
        }
        if (!$kategoriList->contains($barang->kategori) && $barang->kategori) {
            $kategoriList->push($barang->kategori);
        }

        $lokasiList = LokasiBarang::where('jenis_barang', $jenis)->orderBy('nama_lokasi')->pluck('nama_lokasi');
        if (!$lokasiList->contains($barang->lokasi_blok) && $barang->lokasi_blok) {
            $lokasiList->push($barang->lokasi_blok);
        }

        return view('gudang.gudang_edit', compact('barang', 'kategoriList', 'lokasiList'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $user = Auth::user();
        if ($user->role === 'pic_gudang' && $barang->jenis_barang === 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengelola barang laboratorium.');
        }
        if ($user->role === 'pic_lab' && $barang->jenis_barang !== 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengelola barang gudang general/lapangan.');
        }

        if ($request->filled('stok_jumlah') && is_array($request->stok_jumlah)) {
            $normalizedStok = [];
            foreach ($request->stok_jumlah as $k => $v) {
                $normalizedStok[$k] = \App\Services\StockFormatter::parseNumberInput($v) ?? $v;
            }
            $request->merge(['stok_jumlah' => $normalizedStok]);
        }

        $validated = $request->validate([
            'kode_barang'  => 'nullable|string|max:50|unique:barangs,kode_barang,' . $id,
            'nama_barang'  => [
                'required', 'string', 'max:255',
                Rule::unique('barangs')->where(fn($query) => empty($request->merk) ? $query->whereNull('merk') : $query->where('merk', $request->merk))->ignore($id)
            ],
            'merk'         => 'nullable|string|max:255',
            'jenis_barang' => 'required|in:lapangan,lab',
            'kategori'     => 'required|string|max:100',
            'lokasi_blok'  => 'required|string|max:100',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_barang.unique' => 'Barang dengan nama ini sudah terdaftar di sistem.'
        ]);

        $barang = Barang::findOrFail($id);

        if ($user->role === 'pic_gudang') {
            $validated['jenis_barang'] = 'lapangan';
        } elseif ($user->role === 'pic_lab') {
            $validated['jenis_barang'] = 'lab';
        }

        if ($request->hasFile('gambar')) {
            FilebaseStorage::delete($barang->gambar);
            $validated['gambar'] = FilebaseStorage::upload(
                $request->file('gambar'),
                $this->gudangImageFolder($validated['jenis_barang'])
            );
        }

        $validated['updated_by'] = Auth::id();
        $barang->update($validated);

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_BARANG,
            'edit',
            "Data barang '{$barang->nama_barang}' [{$barang->jenis_label}] diperbarui oleh " . Auth::user()->name . " (" . Auth::user()->role_label . ").",
            AktivitasGudang::MUTASI_NETRAL,
            $barang->id,
            $barang->nama_barang
        );

        return redirect()->route('gudang')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $user = Auth::user();
        if ($user->role === 'pic_gudang' && $barang->jenis_barang === 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus barang laboratorium.');
        }
        if ($user->role === 'pic_lab' && $barang->jenis_barang !== 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus barang gudang general/lapangan.');
        }

        $namaBarang  = $barang->nama_barang;
        $kodeBarang  = $barang->kode_barang;
        $jenisLabel  = $barang->jenis_label;
        $highestUnit = $barang->highest_satuan ?: null;
        $stokSebelum = $barang->calculateTotalStokInUnit($highestUnit);

        FilebaseStorage::delete($barang->gambar);

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_BARANG,
            'hapus',
            "Barang '{$namaBarang}' [{$jenisLabel}] (Kode: {$kodeBarang}) dihapus dari gudang oleh " . Auth::user()->name . " (" . Auth::user()->role_label . ").",
            AktivitasGudang::MUTASI_KELUAR,
            $barang->id,
            $namaBarang,
            $stokSebelum,
            $highestUnit,
            $kodeBarang,
            null,
            $stokSebelum,
            0.0,
            'Hapus Barang'
        );

        $barang->delete();

        return redirect()->route('gudang')->with('success', 'Data barang berhasil dihapus!');
    }

    public function destroyGambar($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar) {
            FilebaseStorage::delete($barang->gambar);
            $barang->update(['gambar' => null]);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_BARANG,
                'edit',
                "Foto barang '{$barang->nama_barang}' dihapus oleh " . Auth::user()->name . '.',
                AktivitasGudang::MUTASI_NETRAL,
                $barang->id,
                $barang->nama_barang
            );
        }

        return back()->with('success', 'Foto barang berhasil dihapus!');
    }

    public function show($id)
    {
        $user = Auth::user();
        if ($user->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home']);
        }
        if ($user->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']);
        }

        $barang = Barang::with(['creator', 'updater', 'batches' => function($query) {
            $query->orderBy('batch_no', 'asc')
                  ->orderByRaw("CASE kondisi
                      WHEN 'Sudah Terbuka' THEN 1 WHEN 'Sisa Sedikit' THEN 1
                      WHEN 'Hampir Habis' THEN 1 WHEN 'Bekas Pakai - Perlu Perbaikan' THEN 1
                      WHEN 'Bekas Pakai - Bagus' THEN 2 WHEN 'Sudah Dipakai' THEN 2
                      ELSE 3 END ASC")
                  ->orderBy('tanggal_kadaluarsa', 'asc');
        }])->findOrFail($id);

        $batchGroups = $barang->batches->groupBy('batch_no');
        $nextBatchNo = BarangBatch::nextBatchNo($barang->id);
        $satuans     = SatuanBarang::forKategori($barang->kategori)->orderBy('nama_satuan')->get();
        $kondisiList = SatuanBarang::kondisiByKategori($barang->kategori);

        $riwayatAktivitas = AktivitasGudang::where('barang_id', $barang->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(25)
            ->get();

        return view('gudang.gudang_show', compact('barang', 'batchGroups', 'nextBatchNo', 'satuans', 'kondisiList', 'riwayatAktivitas'));
    }

    public function export(WarehouseExportService $exportService)
    {
        return $exportService->exportCsv();
    }

    private function gudangImageFolder(string $jenisBarang): string
    {
        return $jenisBarang === 'lab' ? 'gudang/lab' : 'gudang/lapangan';
    }
}
