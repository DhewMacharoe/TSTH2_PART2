<?php

namespace App\Services;

use App\Models\AktivitasGudang;
use App\Models\BarangBatch;
use App\Models\PermintaanBarang;
use App\Models\SatuanBarang;
use App\Models\SatuanKonversi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PermintaanFifoService
{
    /**
     * Proses pengambilan barang oleh requester menggunakan urutan FIFO atomik (transaction + lockForUpdate).
     */
    public function handleVerifyPickup(PermintaanBarang $permintaan, ?string $fotoPath = null)
    {
        PermintaanBarang::ensureTrackingSchema();
        AktivitasGudang::ensureLedgerSchema();

        return DB::transaction(function () use ($permintaan, $fotoPath) {
            $lockedPermintaan = PermintaanBarang::with(['barang', 'user'])
                ->where('id', $permintaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPermintaan->status !== PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN) {
                return back()->with('error', 'Permintaan ini sudah diproses sebelumnya (status saat ini: ' . $lockedPermintaan->status . ').');
            }

            $barang = $lockedPermintaan->barang;
            if (!$barang) {
                return back()->with('error', 'Data barang tidak ditemukan.');
            }

            $requestedQty    = (float) $lockedPermintaan->jumlah;
            $requestedSatuan = strtolower(trim((string) $lockedPermintaan->satuan_diminta));

            // Kunci seluruh batch barang terkait agar 100 permintaan bersamaan tidak saling menimpa
            $batches = BarangBatch::with('barang')
                ->where('barang_id', $barang->id)
                ->where('stok', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('tanggal_kadaluarsa')
                      ->orWhere('tanggal_kadaluarsa', '>=', now()->startOfDay());
                })
                ->lockForUpdate()
                ->get()
                ->filter(function ($batch) {
                    $details = is_array($batch->stok_detail)
                        ? $batch->stok_detail
                        : json_decode($batch->stok_detail ?? '[]', true);
                    if (empty($details)) {
                        return SatuanBarang::kondisiPriority($batch->kondisi ?? '') !== 99;
                    }
                    foreach ($details as $item) {
                        if ((float) ($item['stok'] ?? 0) > 1e-12 && SatuanBarang::kondisiPriority($item['kondisi'] ?? '') !== 99) {
                            return true;
                        }
                    }
                    return false;
                })
                ->sort(function ($a, $b) {
                    $prioA = $this->getMinBatchPriority($a);
                    $prioB = $this->getMinBatchPriority($b);
                    if ($prioA !== $prioB) {
                        return $prioA <=> $prioB;
                    }
                    $dateA = $a->tanggal_kedatangan ? $a->tanggal_kedatangan->timestamp : PHP_INT_MAX;
                    $dateB = $b->tanggal_kedatangan ? $b->tanggal_kedatangan->timestamp : PHP_INT_MAX;
                    if ($dateA !== $dateB) {
                        return $dateA <=> $dateB;
                    }
                    return $a->id <=> $b->id;
                })
                ->values();

            // Pre-check ketersediaan stok & saldo awal barang dalam satuan permintaan sebelum FIFO deduction
            $stokSebelumTotal = $barang->calculateTotalStokInUnit($requestedSatuan);
            $totalAvailable = 0.0;
            foreach ($batches as $batch) {
                $totalAvailable += $batch->getAvailableStokBySatuan($requestedSatuan);
            }

            if ($totalAvailable + 1e-12 < $requestedQty) {
                $shortage = StockFormatter::formatDecimal(max(0.0, $requestedQty - $totalAvailable));
                return back()->with('error', 'Stok tidak mencukupi untuk memenuhi permintaan. Kekurangan: ' . $shortage . ' ' . strtoupper($requestedSatuan) . '.');
            }

            $remaining   = $requestedQty;
            $allocations = [];

            foreach ($batches as $batch) {
                if ($remaining <= 1e-12) {
                    break;
                }

                $available = $batch->getAvailableStokBySatuan($requestedSatuan);
                if ($available > 1e-12) {
                    $take = min($available, $remaining);
                    $batchAllocs = $batch->decrementStokBySatuan($requestedSatuan, $take);
                    foreach ($batchAllocs as $alloc) {
                        $allocations[] = $alloc;
                    }
                    $remaining = round(max(0.0, $remaining - $take), 12);
                }
            }

            if ($remaining > 1e-10) {
                // Throw untuk rollback transaction jika terjadi selisih tak terduga
                throw new \RuntimeException('Gagal memotong seluruh jumlah permintaan dari batch.');
            }

            $stokSesudahTotal = $barang->calculateTotalStokInUnit($requestedSatuan);
            $batchNumbers = array_values(array_unique(array_filter(array_map(
                fn ($a) => !empty($a['batch_no']) ? '#' . ltrim((string) $a['batch_no'], 'B') : null,
                $allocations
            ))));
            $batchLabel = !empty($batchNumbers) ? implode(', ', $batchNumbers) : null;

            $updatePickup = [
                'status'              => PermintaanBarang::STATUS_BARANG_DIAMBIL,
                'foto_pengambilan'    => $fotoPath ?? $lockedPermintaan->foto_pengambilan,
                'tanggal_pengambilan' => now(),
            ];
            if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'batch_alokasi')) {
                $updatePickup['batch_alokasi'] = $allocations;
            }
            $lockedPermintaan->update($updatePickup);

            $qtyFormatted = StockFormatter::formatDecimal($requestedQty);
            $userName     = Auth::user()?->name ?? ($lockedPermintaan->user?->name ?? 'Pemohon');
            $kodeTag      = $barang->kode_barang ? " [#{$barang->kode_barang}]" : '';

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'pengambilan',
                "Permintaan #{$lockedPermintaan->id}: {$qtyFormatted} " . strtoupper($requestedSatuan) . " '{$barang->nama_barang}'{$kodeTag} diambil oleh {$userName}. Stok otomatis dipotong.",
                AktivitasGudang::MUTASI_KELUAR,
                $barang->id,
                $barang->nama_barang,
                $requestedQty,
                $requestedSatuan,
                $barang->kode_barang,
                $batchLabel,
                $stokSebelumTotal,
                $stokSesudahTotal,
                "REQ #{$lockedPermintaan->id}"
            );

            return redirect()->route('permintaan.index')
                ->with('success', 'Pengambilan ' . $qtyFormatted . ' ' . strtoupper($requestedSatuan) . ' ' . $barang->nama_barang . ' berhasil dikonfirmasi. Stok otomatis dipotong (FIFO).');
        });
    }

    /**
     * Verifikasi pengembalian barang oleh PIC secara atomik & mengembalikan sisa stok tepat ke batch asalnya
     * (dengan konversi otomatis ke satuan batch, misal 5 kg dikembalikan -> +0.5 karung).
     */
    public function handleVerifyReturn(PermintaanBarang $permintaan, ?int $verifierId = null)
    {
        PermintaanBarang::ensureTrackingSchema();
        AktivitasGudang::ensureLedgerSchema();

        return DB::transaction(function () use ($permintaan, $verifierId) {
            $lockedPermintaan = PermintaanBarang::with(['barang', 'user'])
                ->where('id', $permintaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPermintaan->status !== PermintaanBarang::STATUS_VERIFIKASI_PENGEMBALIAN) {
                return redirect()->route('permintaan.index')->with('error', "Pengembalian permintaan #{$lockedPermintaan->id} sudah diproses sebelumnya (status saat ini: {$lockedPermintaan->status}).");
            }

            $barang     = $lockedPermintaan->barang;
            $returnQty  = (float) ($lockedPermintaan->jumlah_dikembalikan ?? 0);
            $returnUnit = strtolower(trim((string) ($lockedPermintaan->satuan_dikembalikan ?: $lockedPermintaan->satuan_diminta)));
            $kondisi    = $lockedPermintaan->kondisi_pengembalian ?? 'Bekas Pakai';

            $convertedDetails   = [];
            $returnedBatchNums  = [];
            $stokSebelumReturn  = null;
            $stokSesudahReturn  = null;

            if (!$lockedPermintaan->is_habis_pakai_saat_lapor && $returnQty > 1e-12 && $barang) {
                $stokSebelumReturn = $barang->calculateTotalStokInUnit($returnUnit);
                $allocations = is_array($lockedPermintaan->batch_alokasi) ? $lockedPermintaan->batch_alokasi : [];
                $remainingToReturnInReturnUnit = $returnQty;

                if (!empty($allocations)) {
                    $batchIds = array_values(array_unique(array_column($allocations, 'batch_id')));
                    $lockedBatches = BarangBatch::with('barang')
                        ->whereIn('id', $batchIds)
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    // Kembalikan dalam urutan terbalik dari pengambilan (LIFO terhadap alokasi)
                    $reversedAllocs = array_reverse($allocations);
                    $lastIdx        = count($reversedAllocs) - 1;

                    foreach ($reversedAllocs as $i => $alloc) {
                        if ($remainingToReturnInReturnUnit <= 1e-12) {
                            break;
                        }

                        $batch = $lockedBatches->get($alloc['batch_id'] ?? null);
                        if (!$batch) {
                            continue;
                        }

                        $batchUnit = strtolower(trim((string) ($alloc['satuan_asal'] ?? $returnUnit)));
                        $maxTakenInOriginal = (float) ($alloc['jumlah_asal'] ?? 0);

                        // Konversi remaining return -> satuan batch
                        $multReturnToBatch = SatuanKonversi::getMultiplier($barang->kategori, $returnUnit, $batchUnit);
                        $portionInReturnUnit = $remainingToReturnInReturnUnit;

                        if ($i < $lastIdx && $multReturnToBatch !== null && $multReturnToBatch > 0 && $maxTakenInOriginal > 0) {
                            $maxAllowedInReturnUnit = $maxTakenInOriginal / $multReturnToBatch;
                            $portionInReturnUnit    = min($remainingToReturnInReturnUnit, $maxAllowedInReturnUnit);
                        }

                        $added = $batch->incrementStokBySatuan($returnUnit, $kondisi, $portionInReturnUnit, $batchUnit);
                        if (($added['qty'] ?? 0) > 1e-12) {
                            $bNum = (int) ltrim((string) $batch->batch_no, 'B');
                            $returnedBatchNums[] = '#' . ltrim((string) $batch->batch_no, 'B');
                            $convertedDetails[] = StockFormatter::formatDecimal($added['qty']) . ' ' . strtoupper($added['unit']) . ' (Batch #' . $bNum . ')';
                        }

                        $remainingToReturnInReturnUnit = round(max(0.0, $remainingToReturnInReturnUnit - $portionInReturnUnit), 12);
                    }
                }

                // Fallback jika alokasi batch kosong atau batch asal sudah tidak ditemukan
                if ($remainingToReturnInReturnUnit > 1e-12) {
                    $fallbackBatch = BarangBatch::with('barang')
                        ->where('barang_id', $barang->id)
                        ->lockForUpdate()
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($fallbackBatch) {
                        $details    = is_array($fallbackBatch->stok_detail) ? $fallbackBatch->stok_detail : json_decode($fallbackBatch->stok_detail ?? '[]', true);
                        $batchUnit  = !empty($details) ? ($details[0]['satuan'] ?? $returnUnit) : ($fallbackBatch->satuan ?: $returnUnit);
                        $added      = $fallbackBatch->incrementStokBySatuan($returnUnit, $kondisi, $remainingToReturnInReturnUnit, $batchUnit);
                        if (($added['qty'] ?? 0) > 1e-12) {
                            $returnedBatchNums[] = '#' . ltrim((string) $fallbackBatch->batch_no, 'B');
                            $convertedDetails[] = StockFormatter::formatDecimal($added['qty']) . ' ' . strtoupper($added['unit']);
                        }
                    }
                }

                $stokSesudahReturn = $barang->calculateTotalStokInUnit($returnUnit);
            }

            $batchReturnLabel = !empty($returnedBatchNums) ? implode(', ', array_values(array_unique($returnedBatchNums))) : null;

            $uid = $verifierId ?? Auth::id();
            $updateReturnVerify = [
                'status'               => PermintaanBarang::STATUS_BARANG_DIKEMBALIKAN,
                'tanggal_pengembalian' => now(),
                'verified_by'          => $uid,
                'verified_at'          => now(),
                'staff_gudang_id'      => $uid,
            ];
            if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'alasan_penolakan_pengembalian')) {
                $updateReturnVerify['alasan_penolakan_pengembalian'] = null;
            }
            $lockedPermintaan->update($updateReturnVerify);

            $verifier = Auth::user();
            $verifierText = $verifier ? ($verifier->name . ' (' . ($verifier->role_label ?? $verifier->role) . ')') : 'PIC';

            if (!$lockedPermintaan->is_habis_pakai_saat_lapor && $returnQty > 1e-12) {
                $qtyLabel     = StockFormatter::formatDecimal($returnQty) . ' ' . strtoupper($returnUnit);
                $konvSuffix   = !empty($convertedDetails) ? ' -> Masuk stok: ' . implode(', ', $convertedDetails) : '';
                $kodeTag      = $barang?->kode_barang ? " [#{$barang->kode_barang}]" : '';
                AktivitasLogger::catat(
                    AktivitasGudang::MODUL_PERMINTAAN,
                    'verifikasi_kembali',
                    "Permintaan #{$lockedPermintaan->id}: Pengembalian {$qtyLabel} '{$barang?->nama_barang}'{$kodeTag} diverifikasi oleh {$verifierText}. Kondisi: {$kondisi}.{$konvSuffix}",
                    AktivitasGudang::MUTASI_MASUK,
                    $lockedPermintaan->barang_id,
                    $barang?->nama_barang,
                    $returnQty,
                    $returnUnit,
                    $barang?->kode_barang,
                    $batchReturnLabel,
                    $stokSebelumReturn,
                    $stokSesudahReturn,
                    "REQ #{$lockedPermintaan->id}"
                );
            } else {
                AktivitasLogger::catat(
                    AktivitasGudang::MODUL_PERMINTAAN,
                    'verifikasi_kembali',
                    "Permintaan #{$lockedPermintaan->id}: Laporan barang habis pakai '{$barang?->nama_barang}' diverifikasi oleh {$verifierText} (tidak ada stok kembali).",
                    AktivitasGudang::MUTASI_NETRAL,
                    $lockedPermintaan->barang_id,
                    $barang?->nama_barang,
                    0,
                    $returnUnit,
                    $barang?->kode_barang,
                    null,
                    null,
                    null,
                    "REQ #{$lockedPermintaan->id}"
                );
            }

            return redirect()->route('permintaan.index')
                ->with('success', 'Pengembalian berhasil diverifikasi & stok gudang telah diperbarui otomatis.');
        });
    }

    private function getMinBatchPriority($batch): int
    {
        $details = is_array($batch->stok_detail)
            ? $batch->stok_detail
            : json_decode($batch->stok_detail ?? '[]', true);
        if (empty($details)) {
            return SatuanBarang::kondisiPriority($batch->kondisi ?? '');
        }
        $minPrio = 99;
        foreach ($details as $item) {
            if ((float) ($item['stok'] ?? 0) > 1e-12) {
                $p = SatuanBarang::kondisiPriority($item['kondisi'] ?? '');
                if ($p < $minPrio) {
                    $minPrio = $p;
                }
            }
        }
        return $minPrio;
    }
}
