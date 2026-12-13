<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasGudang;
use App\Models\Barang;
use App\Models\BarangBatch;
use App\Services\AktivitasLogger;
use App\Services\StockFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GudangBatchController extends Controller
{
    /**
     * Tambah batch baru (bisa multi item dalam satu batch) secara atomik.
     */
    public function addBatch(Request $permintaan, $id)
    {
        if ($permintaan->filled('stok_jumlah') && is_array($permintaan->stok_jumlah)) {
            $normalized = [];
            foreach ($permintaan->stok_jumlah as $k => $v) {
                $normalized[$k] = StockFormatter::parseNumberInput($v) ?? $v;
            }
            $permintaan->merge(['stok_jumlah' => $normalized]);
        }

        $permintaan->validate([
            'tanggal_kedatangan'   => 'required|date',
            'tanggal_kadaluarsa'   => 'nullable|date|after_or_equal:tanggal_kedatangan',
            'stok_jumlah'          => 'required|array',
            'stok_jumlah.*'        => 'required|numeric|gt:0',
            'stok_satuan'          => 'required|array',
            'stok_satuan.*'        => 'required|string',
            'stok_kondisi'         => 'required|array',
            'stok_kondisi.*'       => 'required|string',
        ]);

        $barang = Barang::findOrFail($id);
        $user   = Auth::user();
        if ($user->role === 'pic_gudang' && $barang->jenis_barang === 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menambah batch barang laboratorium.');
        }
        if ($user->role === 'pic_lab' && $barang->jenis_barang !== 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menambah batch barang gudang general/lapangan.');
        }

        AktivitasGudang::ensureLedgerSchema();

        $batchNo = DB::transaction(function () use ($permintaan, $barang) {
            Barang::where('id', $barang->id)->lockForUpdate()->first();
            $batchNo    = BarangBatch::nextBatchNo($barang->id);
            $stokDetail = [];
            $totalStok  = 0.0;

            $stokJumlah  = $permintaan->input('stok_jumlah', []);
            $stokSatuan  = $permintaan->input('stok_satuan', []);
            $stokKondisi = $permintaan->input('stok_kondisi', []);

            $satuanLabel = $stokSatuan[0] ?? null;
            $stokSebelum = $barang->calculateTotalStokInUnit($satuanLabel);

            for ($i = 0; $i < count($stokJumlah); $i++) {
                $qtyVal = round((float) $stokJumlah[$i], 12);
                $stokDetail[] = [
                    'kondisi' => $stokKondisi[$i] ?? '-',
                    'satuan'  => $stokSatuan[$i] ?? '-',
                    'stok'    => $qtyVal,
                ];
                $totalStok += $qtyVal;
            }

            $totalStok = round($totalStok, 12);

            BarangBatch::create([
                'barang_id'          => $barang->id,
                'batch_no'           => $batchNo,
                'created_by'         => Auth::id(),
                'tanggal_kedatangan' => $permintaan->tanggal_kedatangan,
                'tanggal_kadaluarsa' => $permintaan->tanggal_kadaluarsa,
                'stok'               => $totalStok,
                'stok_detail'        => $stokDetail,
            ]);

            $stokSesudah  = $barang->calculateTotalStokInUnit($satuanLabel);
            $deltaMasuk   = round(max(0.0, $stokSesudah - $stokSebelum), 12) ?: $totalStok;
            $qtyFormatted = StockFormatter::formatDecimal($deltaMasuk);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_BATCH,
                'restock',
                "Restock Batch {$batchNo} untuk '{$barang->nama_barang}' sebanyak {$qtyFormatted} " . strtoupper((string) $satuanLabel) . " oleh " . Auth::user()->name . '.',
                AktivitasGudang::MUTASI_MASUK,
                $barang->id,
                $barang->nama_barang,
                $deltaMasuk,
                $satuanLabel,
                $barang->kode_barang,
                '#' . ltrim((string) $batchNo, 'B'),
                $stokSebelum,
                $stokSesudah,
                "Batch {$batchNo}"
            );

            return $batchNo;
        });

        return redirect()->route('gudang.show', $barang->id)
            ->with('success', 'Batch ' . $batchNo . ' berhasil ditambahkan!');
    }

    /**
     * Tambah item baru ke batch yang sudah ada secara atomik.
     */
    public function addItemToBatch(Request $permintaan, $batchNo)
    {
        $parsedStok = StockFormatter::parseNumberInput($permintaan->input('stok'));
        if ($parsedStok !== null) {
            $permintaan->merge(['stok' => $parsedStok]);
        }

        $permintaan->validate([
            'barang_id'          => 'required|exists:barangs,id',
            'stok'               => 'required|numeric|gt:0',
            'satuan'             => 'required|string|max:50',
            'kondisi'            => 'required|string|max:100',
            'tanggal_kedatangan' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_kedatangan',
        ]);

        $barang = Barang::findOrFail($permintaan->barang_id);
        $user   = Auth::user();
        if ($user->role === 'pic_gudang' && $barang->jenis_barang === 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menambah item ke barang laboratorium.');
        }
        if ($user->role === 'pic_lab' && $barang->jenis_barang !== 'lab') {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menambah item ke barang gudang general/lapangan.');
        }

        $qtyVal = round((float) $permintaan->stok, 12);

        AktivitasGudang::ensureLedgerSchema();

        $ok = DB::transaction(function () use ($permintaan, $barang, $batchNo, $qtyVal) {
            $existingBatch = BarangBatch::where('barang_id', $barang->id)
                ->where('batch_no', $batchNo)
                ->lockForUpdate()
                ->first();

            if (!$existingBatch) {
                return false;
            }

            $stokSebelum = $barang->calculateTotalStokInUnit($permintaan->satuan);

            BarangBatch::create([
                'barang_id'          => $barang->id,
                'batch_no'           => $batchNo,
                'created_by'         => Auth::id(),
                'tanggal_kedatangan' => $existingBatch->tanggal_kedatangan,
                'tanggal_kadaluarsa' => $permintaan->tanggal_kadaluarsa,
                'stok'               => $qtyVal,
                'stok_detail'        => [
                    [
                        'kondisi' => $permintaan->kondisi,
                        'satuan'  => $permintaan->satuan,
                        'stok'    => $qtyVal,
                    ],
                ],
            ]);

            $stokSesudah  = $barang->calculateTotalStokInUnit($permintaan->satuan);
            $qtyFormatted = StockFormatter::formatDecimal($qtyVal);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_BATCH,
                'restock',
                "Penambahan {$qtyFormatted} " . strtoupper($permintaan->satuan) . " pada Batch {$batchNo} '{$barang->nama_barang}' oleh " . Auth::user()->name . '.',
                AktivitasGudang::MUTASI_MASUK,
                $barang->id,
                $barang->nama_barang,
                $qtyVal,
                $permintaan->satuan,
                $barang->kode_barang,
                '#' . ltrim((string) $batchNo, 'B'),
                $stokSebelum,
                $stokSesudah,
                "Batch {$batchNo}"
            );

            return true;
        });

        if (!$ok) {
            return back()->with('error', 'Batch tidak ditemukan.');
        }

        return back()->with('success', 'Item berhasil ditambahkan ke batch ' . $batchNo . '!');
    }

    public function destroyBatch($batch_id)
    {
        AktivitasGudang::ensureLedgerSchema();

        return DB::transaction(function () use ($batch_id) {
            $batch = BarangBatch::with('barang')->where('id', $batch_id)->lockForUpdate()->firstOrFail();
            $user  = Auth::user();
            if ($user->role === 'pic_gudang' && $batch->barang?->jenis_barang === 'lab') {
                abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus batch barang laboratorium.');
            }
            if ($user->role === 'pic_lab' && $batch->barang?->jenis_barang !== 'lab') {
                abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus batch barang gudang general/lapangan.');
            }

            $barang     = $batch->barang;
            $barangName = $barang?->nama_barang ?? 'Barang';
            $batchNo    = $batch->batch_no;
            $stok       = (float) $batch->stok;
            $details    = is_array($batch->stok_detail) ? $batch->stok_detail : json_decode($batch->stok_detail ?? '[]', true);
            $satuan     = !empty($details) ? ($details[0]['satuan'] ?? null) : ($batch->satuan ?? null);
            $mutasi     = $stok > 1e-12 ? AktivitasGudang::MUTASI_KELUAR : AktivitasGudang::MUTASI_NETRAL;

            $stokSebelum = $barang ? $barang->calculateTotalStokInUnit($satuan) : null;
            $batch->delete();
            $stokSesudah = $barang ? $barang->calculateTotalStokInUnit($satuan) : null;

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_BATCH,
                'hapus_batch',
                "Batch {$batchNo} dari '{$barangName}' (stok: " . StockFormatter::formatDecimal($stok) . " " . strtoupper((string) $satuan) . ") dihapus oleh " . Auth::user()->name . '.',
                $mutasi,
                $batch->barang_id,
                $barangName,
                $stok,
                $satuan,
                $barang?->kode_barang,
                '#' . ltrim((string) $batchNo, 'B'),
                $stokSebelum,
                $stokSesudah,
                "Hapus Batch {$batchNo}"
            );

            return back()->with('success', 'Item batch berhasil dihapus!');
        });
    }

    public function destroyBatchItem($itemId)
    {
        AktivitasGudang::ensureLedgerSchema();

        return DB::transaction(function () use ($itemId) {
            $item = BarangBatch::with('barang')->where('id', $itemId)->lockForUpdate()->firstOrFail();
            $user = Auth::user();
            if ($user->role === 'pic_gudang' && $item->barang?->jenis_barang === 'lab') {
                abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus sub-batch barang laboratorium.');
            }
            if ($user->role === 'pic_lab' && $item->barang?->jenis_barang !== 'lab') {
                abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus sub-batch barang gudang general/lapangan.');
            }

            $barang     = $item->barang;
            $barangName = $barang?->nama_barang ?? 'Barang';
            $batchNo    = $item->batch_no;
            $stok       = (float) $item->stok;
            $details    = is_array($item->stok_detail) ? $item->stok_detail : json_decode($item->stok_detail ?? '[]', true);
            $satuan     = !empty($details) ? ($details[0]['satuan'] ?? null) : ($item->satuan ?? null);
            $mutasi     = $stok > 1e-12 ? AktivitasGudang::MUTASI_KELUAR : AktivitasGudang::MUTASI_NETRAL;

            $stokSebelum = $barang ? $barang->calculateTotalStokInUnit($satuan) : null;
            $item->delete();
            $stokSesudah = $barang ? $barang->calculateTotalStokInUnit($satuan) : null;

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_BATCH,
                'hapus_batch',
                "Item batch {$batchNo} dari '{$barangName}' (stok: " . StockFormatter::formatDecimal($stok) . " " . strtoupper((string) $satuan) . ") dihapus oleh " . Auth::user()->name . '.',
                $mutasi,
                $item->barang_id,
                $barangName,
                $stok,
                $satuan,
                $barang?->kode_barang,
                '#' . ltrim((string) $batchNo, 'B'),
                $stokSebelum,
                $stokSesudah,
                "Hapus Batch {$batchNo}"
            );

            return back()->with('success', 'Item batch berhasil dihapus!');
        });
    }
}
