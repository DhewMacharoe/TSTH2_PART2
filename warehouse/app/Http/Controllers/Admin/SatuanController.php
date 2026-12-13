<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\SatuanBarang;
use App\Models\SatuanKonversi;
use App\Models\KategoriBarang;
use App\Models\AktivitasGudang;
use App\Services\AktivitasLogger;
use App\Services\StockFormatter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->role === 'pic_gudang') {
            $selectedJenis = 'lapangan';
        } elseif ($user->role === 'pic_lab') {
            $selectedJenis = 'lab';
        } else {
            $selectedJenis = $request->query('jenis', 'all'); // 'all', 'lapangan', 'lab'
        }

        $allSatuans   = SatuanBarang::orderBy('kategori')->orderBy('nama_satuan')->with('creator')->get();
        $allKonversis = \App\Models\SatuanKonversi::all();

        $query = SatuanBarang::orderBy('kategori')->orderBy('nama_satuan')->with('creator');
        $konversiQuery = \App\Models\SatuanKonversi::query();

        if ($selectedJenis === 'lapangan') {
            $query->where('jenis_barang', 'lapangan');
            $konversiQuery->where('jenis_barang', 'lapangan');
        } elseif ($selectedJenis === 'lab') {
            $query->where('jenis_barang', 'lab');
            $konversiQuery->where('jenis_barang', 'lab');
        }

        $satuans   = $query->get();
        $grouped   = $satuans->groupBy(fn($s) => $s->kategori);
        $konversis = $konversiQuery->get();

        // Statistik
        $totalSatuan           = $allSatuans->count();
        $totalSatuanLapangan   = $allSatuans->where('jenis_barang', 'lapangan')->count();
        $totalSatuanLab        = $allSatuans->where('jenis_barang', 'lab')->count();
        $totalKategoriLapangan = $allSatuans->where('jenis_barang', 'lapangan')->pluck('kategori')->unique()->count();
        $totalKategoriLab      = $allSatuans->where('jenis_barang', 'lab')->pluck('kategori')->unique()->count();
        $totalKonversi         = $allKonversis->count();
        $totalKonversiLapangan = $allKonversis->where('jenis_barang', 'lapangan')->count();
        $totalKonversiLab      = $allKonversis->where('jenis_barang', 'lab')->count();

        // Kategori dari tabel kategori_barangs
        $kategoriLapanganModels = \App\Models\KategoriBarang::lapangan()->orderBy('nama_kategori')->get();
        $kategoriLabModels      = \App\Models\KategoriBarang::lab()->orderBy('nama_kategori')->get();

        $totalKategoriLapangan = $kategoriLapanganModels->count();
        $totalKategoriLab      = $kategoriLabModels->count();

        // Kategori list per jenis untuk dropdown/datalist form
        $kategoriLapangan = $kategoriLapanganModels->pluck('nama_kategori');
        $kategoriLab      = $kategoriLabModels->pluck('nama_kategori');

        if ($user->role === 'pic_gudang') {
            $kategoriList = $kategoriLapangan;
        } elseif ($user->role === 'pic_lab') {
            $kategoriList = $kategoriLab;
        } else {
            $kategoriList = ($selectedJenis === 'lapangan')
                ? $kategoriLapangan
                : (($selectedJenis === 'lab') ? $kategoriLab : \App\Models\KategoriBarang::orderBy('nama_kategori')->pluck('nama_kategori')->unique());
        }

        // Fallback jika database masih kosong
        if ($kategoriLapangan->isEmpty()) {
            $kategoriLapangan = collect(['Pupuk', 'Alat Budidaya', 'Bibit Tanaman', 'Lainnya']);
        }
        if ($kategoriLab->isEmpty()) {
            $kategoriLab = collect(['Bahan Kimia', 'Reagen & Larutan', 'Alat Laboratorium', 'Lainnya']);
        }
        if ($kategoriList->isEmpty()) {
            $kategoriList = collect(['Pupuk', 'Bahan Kimia', 'Alat Budidaya', 'Bibit Tanaman', 'Lainnya']);
        }

        return view('gudang.satuan', compact(
            'satuans', 'grouped', 'kategoriList', 'kategoriLapangan', 'kategoriLab',
            'kategoriLapanganModels', 'kategoriLabModels',
            'konversis', 'selectedJenis',
            'totalSatuan', 'totalSatuanLapangan', 'totalSatuanLab',
            'totalKategoriLapangan', 'totalKategoriLab',
            'totalKonversi', 'totalKonversiLapangan', 'totalKonversiLab'
        ));
    }

    /**
     * API: kembalikan satuan berdasarkan kategori (untuk AJAX filter).
     */
    public function byKategori(string $kategori)
    {
        $satuans = SatuanBarang::forKategori($kategori)
            ->orderBy('nama_satuan')
            ->get(['nama_satuan', 'kategori']);

        $kondisi = SatuanBarang::kondisiByKategori($kategori);

        return response()->json([
            'satuans' => $satuans,
            'kondisi' => $kondisi,
        ]);
    }

    /**
     * Simpan satuan baru.
     */
    public function store(Request $permintaan)
    {
        $user = Auth::user();
        $jenis = $user->role === 'pic_lab' ? 'lab' : ($user->role === 'pic_gudang' ? 'lapangan' : ($permintaan->jenis_barang ?? 'lapangan'));
        $permintaan->merge(['jenis_barang' => $jenis]);

        $permintaan->validate([
            'nama_satuan'  => [
                'required', 'string', 'max:50',
                \Illuminate\Validation\Rule::unique('satuan_barangs')->where(function ($query) use ($permintaan, $jenis) {
                    return $query->where('kategori', trim($permintaan->kategori) ?: null)
                                 ->where('jenis_barang', $jenis);
                })
            ],
            'kategori'     => 'required|string|max:50',
            'jenis_barang' => 'required|in:lapangan,lab',
        ], [
            'nama_satuan.unique' => 'Satuan ini sudah terdaftar di kategori dan tipe peruntukan tersebut.',
        ]);

        $satuan = SatuanBarang::create([
            'nama_satuan'  => strtolower(trim($permintaan->nama_satuan)),
            'kategori'     => trim($permintaan->kategori),
            'jenis_barang' => $jenis,
            'created_by'   => Auth::id(),
        ]);

        // Pastikan kategori juga tercatat di tabel master kategori_barangs
        KategoriBarang::firstOrCreate(
            [
                'nama_kategori' => trim($permintaan->kategori),
                'jenis_barang'  => $jenis,
            ],
            [
                'created_by'    => Auth::id(),
            ]
        );

        $jenisLabel = $satuan->jenis_label;
        AktivitasLogger::catat(
            AktivitasGudang::MODUL_SATUAN,
            'tambah',
            "Satuan baru '{$satuan->nama_satuan}' [{$jenisLabel}] (Kategori: {$satuan->kategori}) ditambahkan oleh " . Auth::user()->name . "."
        );

        return back()->with('success', 'Satuan "' . $permintaan->nama_satuan . '" (' . $jenisLabel . ') berhasil ditambahkan.');
    }

    /**
     * Hapus satuan.
     */
    public function destroy($id)
    {
        $satuan     = SatuanBarang::findOrFail($id);
        $namaSatuan = $satuan->nama_satuan;
        $kategori   = $satuan->kategori;
        $jenisLabel = $satuan->jenis_label;

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_SATUAN,
            'hapus',
            "Satuan '{$namaSatuan}' [{$jenisLabel}] (Kategori: {$kategori}) dihapus oleh " . Auth::user()->name . "."
        );

        $satuan->delete();
        return back()->with('success', 'Satuan "' . $namaSatuan . '" (' . $jenisLabel . ') berhasil dihapus.');
    }

    public function storeKonversi(Request $permintaan)
    {
        $parsedMult = StockFormatter::parseNumberInput($permintaan->input('multiplier'));
        if ($parsedMult !== null) {
            $permintaan->merge(['multiplier' => $parsedMult]);
        }

        $permintaan->validate([
            'kategori'     => 'required|string|max:50',
            'jenis_barang' => 'nullable|in:lapangan,lab',
            'dari_satuan'  => 'required|string|max:50',
            'ke_satuan'    => 'required|string|max:50|different:dari_satuan',
            'multiplier'   => 'required|numeric|gt:0',
        ]);

        $user  = Auth::user();
        $jenis = $user->role === 'pic_lab'
            ? 'lab'
            : ($user->role === 'pic_gudang' ? 'lapangan' : $permintaan->jenis_barang);

        if (!$jenis) {
            $matchingSatuan = SatuanBarang::where('kategori', $permintaan->kategori)->first();
            $jenis = $matchingSatuan?->jenis_barang ?? 'lapangan';
        }

        $kategori = trim((string) $permintaan->kategori);
        $dari     = strtolower(trim((string) $permintaan->dari_satuan));
        $ke       = strtolower(trim((string) $permintaan->ke_satuan));
        $mult     = round((float) $permintaan->multiplier, 16);

        KategoriBarang::firstOrCreate(
            ['nama_kategori' => $kategori, 'jenis_barang' => $jenis],
            ['created_by' => Auth::id()]
        );

        foreach ([$dari, $ke] as $u) {
            SatuanBarang::firstOrCreate(
                ['nama_satuan' => $u, 'kategori' => $kategori, 'jenis_barang' => $jenis],
                ['created_by' => Auth::id()]
            );
        }

        SatuanKonversi::updateOrCreate(
            [
                'kategori'    => $kategori,
                'dari_satuan' => $dari,
                'ke_satuan'   => $ke,
            ],
            [
                'jenis_barang' => $jenis,
                'multiplier'   => $mult,
            ]
        );

        $jenisLabel = $jenis === 'lab' ? 'Barang Lab' : 'Barang Lapangan';
        AktivitasLogger::catat(
            AktivitasGudang::MODUL_KONVERSI,
            'tambah',
            "Konversi satuan {$dari} -> {$ke} (x" . StockFormatter::formatDecimal($mult, 12) . ") [{$jenisLabel} - Kategori: {$kategori}] ditambahkan oleh " . Auth::user()->name . "."
        );

        return back()->with('success', 'Konversi satuan berhasil ditambahkan.')->with('active_tab', 'konversi');
    }

    /**
     * 1-Klik Generate Rantai Satuan Standar SI (Massa & Volume) meski mulai dari database kosong.
     */
    public function presetSi(Request $request)
    {
        $request->validate([
            'kategori'     => 'required|string|max:50',
            'jenis_barang' => 'nullable|in:lapangan,lab',
            'preset'       => 'required|in:massa,volume,keduanya',
        ]);

        $user     = Auth::user();
        $jenis    = $user->role === 'pic_lab' ? 'lab' : ($user->role === 'pic_gudang' ? 'lapangan' : ($request->jenis_barang ?? 'lab'));
        $kategori = trim((string) $request->kategori);

        $massEdges = [
            ['ton', 'kuintal', 10],
            ['kuintal', 'kg', 100],
            ['kg', 'hg', 10],
            ['hg', 'dag', 10],
            ['dag', 'gram', 10],
            ['gram', 'g', 1],
            ['gram', 'dg', 10],
            ['dg', 'cg', 10],
            ['cg', 'mg', 10],
            ['mg', 'ug', 1000],
            ['ug', 'ng', 1000],
        ];

        $volEdges = [
            ['kl', 'liter', 1000],
            ['liter', 'l', 1],
            ['liter', 'dl', 10],
            ['dl', 'cl', 10],
            ['cl', 'ml', 10],
            ['ml', 'cc', 1],
            ['ml', 'ul', 1000],
            ['ul', 'nl', 1000],
        ];

        $edges = match ($request->preset) {
            'massa'  => $massEdges,
            'volume' => $volEdges,
            default  => array_merge($massEdges, $volEdges),
        };

        $stats = DB::transaction(function () use ($kategori, $jenis, $edges) {
            KategoriBarang::firstOrCreate(
                ['nama_kategori' => $kategori, 'jenis_barang' => $jenis],
                ['created_by' => Auth::id()]
            );

            $unitSet = [];
            foreach ($edges as [$from, $to]) {
                $unitSet[$from] = true;
                $unitSet[$to]   = true;
            }

            $newUnits = 0;
            foreach (array_keys($unitSet) as $u) {
                $created = SatuanBarang::firstOrCreate(
                    ['nama_satuan' => $u, 'kategori' => $kategori, 'jenis_barang' => $jenis],
                    ['created_by' => Auth::id()]
                );
                if ($created->wasRecentlyCreated) {
                    $newUnits++;
                }
            }

            $newRules = 0;
            foreach ($edges as [$from, $to, $mult]) {
                $rule = SatuanKonversi::updateOrCreate(
                    ['kategori' => $kategori, 'dari_satuan' => $from, 'ke_satuan' => $to],
                    ['jenis_barang' => $jenis, 'multiplier' => $mult]
                );
                if ($rule->wasRecentlyCreated) {
                    $newRules++;
                }
            }

            SatuanKonversi::clearGraphCache();
            return ['units' => count($unitSet), 'newUnits' => $newUnits, 'edges' => count($edges), 'newRules' => $newRules];
        });

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_KONVERSI,
            'tambah',
            "Generate preset rantai SI ({$request->preset}) pada kategori '{$kategori}': {$stats['units']} satuan & {$stats['edges']} penghubung rantai oleh " . Auth::user()->name . '.'
        );

        return back()->with('success', "Rantai standar SI ({$stats['units']} satuan & {$stats['edges']} aturan konversi) berhasil dipasang pada kategori '{$kategori}'!")->with('active_tab', 'konversi');
    }

    /**
     * Impor Massal / Rantai Cepat (mendukung copy-paste teks berantai maupun upload CSV/TXT untuk 1000+ satuan).
     */
    public function bulkStoreKonversi(Request $request)
    {
        $request->validate([
            'kategori'     => 'required|string|max:50',
            'jenis_barang' => 'nullable|in:lapangan,lab',
            'bulk_lines'   => 'nullable|string',
            'bulk_file'    => 'nullable|file|mimes:csv,txt|max:5120',
        ]);

        $rawText = (string) $request->input('bulk_lines', '');
        if ($request->hasFile('bulk_file')) {
            $rawText .= "\n" . file_get_contents($request->file('bulk_file')->getRealPath());
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawText) ?: [];
        $user  = Auth::user();
        $defaultJenis    = $user->role === 'pic_lab' ? 'lab' : ($user->role === 'pic_gudang' ? 'lapangan' : ($request->jenis_barang ?? 'lapangan'));
        $defaultKategori = trim((string) $request->kategori);

        $parsedPairs = [];
        $errors      = [];

        foreach ($lines as $idx => $rawLine) {
            $lineNo = $idx + 1;
            $line   = trim((string) $rawLine);
            if ($line === '' || str_starts_with($line, '#') || str_starts_with($line, '//')) {
                continue;
            }

            // Lewati baris header CSV umum
            $lowerLine = strtolower($line);
            if ($lineNo === 1 && (str_contains($lowerLine, 'dari_satuan') || str_contains($lowerLine, 'satuan_besar'))) {
                continue;
            }

            // Format A: Rantai "=" misal "1 karung = 10 kg = 10000 gram" atau "1 tabung_c = 0,0001 ml = 0,1 ul"
            if (str_contains($line, '=')) {
                $segments = array_map('trim', explode('=', $line));
                if (count($segments) < 2) {
                    $errors[] = "Baris {$lineNo}: format rantai '=' tidak valid.";
                    continue;
                }

                $parsedSegments = [];
                $validLine = true;
                foreach ($segments as $segIdx => $seg) {
                    // Tangkap optional angka/pecahan di depan + nama satuan (misal "10 kg", "1/4 botol", "0,0001 ml", atau "palet")
                    if (preg_match('/^([\d\.,\/\s]+?)\s+([a-zA-Z0-9_\-\.\(\)\/%]+(?:\s+[a-zA-Z0-9_\-\.\(\)\/%]+)*)$/', $seg, $m)) {
                        $val  = StockFormatter::parseNumberInput($m[1]);
                        $unit = strtolower(trim($m[2]));
                    } elseif ($segIdx === 0 && preg_match('/^([a-zA-Z0-9_\-\.\(\)\/%]+)$/', $seg, $m)) {
                        $val  = 1.0;
                        $unit = strtolower(trim($m[1]));
                    } else {
                        $val  = null;
                        $unit = '';
                    }

                    if ($val === null || $val <= 0 || $unit === '') {
                        $errors[] = "Baris {$lineNo}: segmen '{$seg}' tidak dapat dibaca.";
                        $validLine = false;
                        break;
                    }
                    $parsedSegments[] = [$val, $unit];
                }

                if ($validLine) {
                    for ($i = 0; $i < count($parsedSegments) - 1; $i++) {
                        [$qtyA, $unitA] = $parsedSegments[$i];
                        [$qtyB, $unitB] = $parsedSegments[$i + 1];
                        if ($unitA === $unitB) {
                            continue;
                        }
                        $ratio = $qtyB / $qtyA;
                        if ($ratio > 0) {
                            $parsedPairs[] = [
                                'kategori' => $defaultKategori,
                                'dari'     => $unitA,
                                'ke'       => $unitB,
                                'mult'     => $ratio,
                            ];
                        }
                    }
                }
                continue;
            }

            // Format B: CSV / Tabular "dari_satuan, ke_satuan, multiplier[, kategori]" (mendukung koma atau semicolon atau tab)
            $delim = str_contains($line, "\t") ? "\t" : (str_contains($line, ';') ? ';' : ',');
            $cols  = array_map('trim', explode($delim, $line));
            if (count($cols) >= 3) {
                $dari = strtolower($cols[0]);
                $ke   = strtolower($cols[1]);
                $mult = StockFormatter::parseNumberInput($cols[2]);
                $kat  = !empty($cols[3]) ? trim($cols[3]) : $defaultKategori;

                if ($dari !== '' && $ke !== '' && $dari !== $ke && $mult !== null && $mult > 0) {
                    $parsedPairs[] = [
                        'kategori' => $kat,
                        'dari'     => $dari,
                        'ke'       => $ke,
                        'mult'     => $mult,
                    ];
                } else {
                    $errors[] = "Baris {$lineNo}: nilai CSV '{$line}' tidak valid.";
                }
            } else {
                $errors[] = "Baris {$lineNo}: format tidak dikenali (gunakan `1 unit_a = 10 unit_b` atau `unit_a, unit_b, 10`).";
            }
        }

        if (empty($parsedPairs)) {
            return back()->with('error', !empty($errors)
                ? 'Tidak ada aturan konversi valid. ' . implode(' ', array_slice($errors, 0, 3))
                : 'Masukkan minimal satu baris konversi atau unggah file CSV/TXT.')
                ->with('active_tab', 'konversi');
        }

        $summary = DB::transaction(function () use ($parsedPairs, $defaultJenis) {
            $createdUnits = 0;
            $savedRules   = 0;
            $seenCats     = [];
            $seenUnits    = [];

            foreach ($parsedPairs as $pair) {
                $kat  = $pair['kategori'];
                $dari = $pair['dari'];
                $ke   = $pair['ke'];

                if (!isset($seenCats[$kat])) {
                    KategoriBarang::firstOrCreate(
                        ['nama_kategori' => $kat, 'jenis_barang' => $defaultJenis],
                        ['created_by' => Auth::id()]
                    );
                    $seenCats[$kat] = true;
                }

                foreach ([$dari, $ke] as $u) {
                    $uKey = $kat . '||' . $u;
                    if (!isset($seenUnits[$uKey])) {
                        $sat = SatuanBarang::firstOrCreate(
                            ['nama_satuan' => $u, 'kategori' => $kat, 'jenis_barang' => $defaultJenis],
                            ['created_by' => Auth::id()]
                        );
                        if ($sat->wasRecentlyCreated) {
                            $createdUnits++;
                        }
                        $seenUnits[$uKey] = true;
                    }
                }

                SatuanKonversi::updateOrCreate(
                    ['kategori' => $kat, 'dari_satuan' => $dari, 'ke_satuan' => $ke],
                    ['jenis_barang' => $defaultJenis, 'multiplier' => round((float) $pair['mult'], 16)]
                );
                $savedRules++;
            }

            SatuanKonversi::clearGraphCache();
            return ['rules' => $savedRules, 'units' => $createdUnits, 'uniqueUnits' => count($seenUnits)];
        });

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_KONVERSI,
            'tambah',
            "Impor massal {$summary['rules']} aturan konversi & {$summary['units']} satuan baru ({$summary['uniqueUnits']} satuan unik terhubung) oleh " . Auth::user()->name . '.'
        );

        $msg = "Berhasil menghubungkan {$summary['rules']} aturan konversi ({$summary['units']} satuan baru otomatis dibuat).";
        if (!empty($errors)) {
            $msg .= ' Catatan: ' . count($errors) . ' baris dilewati.';
        }

        return back()->with('success', $msg)->with('active_tab', 'konversi');
    }

    public function destroyKonversi($id)
    {
        $konversi = \App\Models\SatuanKonversi::findOrFail($id);
        $jenisLabel = $konversi->jenis_label ?? ($konversi->jenis_barang === 'lab' ? 'Barang Lab' : 'Barang Lapangan');
        $ket = "Konversi {$konversi->dari_satuan} -> {$konversi->ke_satuan} [{$jenisLabel} - Kategori: {$konversi->kategori}] dihapus oleh " . Auth::user()->name . ".";
        $konversi->delete();

        AktivitasLogger::catat(
            AktivitasGudang::MODUL_KONVERSI,
            'hapus',
            $ket
        );

        return back()->with('success', 'Konversi satuan berhasil dihapus.')->with('active_tab', 'konversi');
    }
}
