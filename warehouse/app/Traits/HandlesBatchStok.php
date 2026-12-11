<?php

namespace App\Traits;

use App\Models\SatuanBarang;
use App\Models\SatuanKonversi;
use Carbon\Carbon;

trait HandlesBatchStok
{
    /**
     * Normalize decimal precision to 6 decimal places (supports e.g. 0.005 ml, 98.5 karung).
     */
    protected function roundQty(float $val): float
    {
        $rounded = round(max(0.0, $val), 6);
        return $rounded <= 1e-7 ? 0.0 : $rounded;
    }

    /**
     * Mendapatkan total stok spesifik dalam batch ini berdasarkan satuan (termasuk konversi transitif).
     */
    public function getStokBySatuan($satuan): float
    {
        $targetSatuan = strtolower(trim((string) $satuan));
        $kategori     = $this->barang?->kategori ?? null;
        $details      = is_array($this->stok_detail) ? $this->stok_detail : json_decode($this->stok_detail ?? '[]', true);
        $total        = 0.0;

        if (empty($details)) {
            $batchSatuan = strtolower(trim((string) ($this->satuan ?? '')));
            if ($batchSatuan !== '') {
                $mult = SatuanKonversi::getMultiplier($kategori, $batchSatuan, $targetSatuan);
                if ($mult !== null && $mult > 0) {
                    $total += (float) $this->stok * $mult;
                }
            }
            return $this->roundQty($total);
        }

        foreach ($details as $item) {
            $itemSatuan = strtolower(trim((string) ($item['satuan'] ?? '')));
            $itemStok   = (float) ($item['stok'] ?? 0);
            if ($itemStok <= 1e-7 || $itemSatuan === '') {
                continue;
            }
            $mult = SatuanKonversi::getMultiplier($kategori, $itemSatuan, $targetSatuan);
            if ($mult !== null && $mult > 0) {
                $total += $itemStok * $mult;
            }
        }

        return $this->roundQty($total);
    }

    /**
     * Mendapatkan total stok yang layak diambil (tidak rusak, tidak kedaluwarsa, konversi otomatis pecahan).
     */
    public function getAvailableStokBySatuan($satuan): float
    {
        if ($this->tanggal_kadaluarsa && Carbon::parse($this->tanggal_kadaluarsa)->endOfDay()->isPast()) {
            return 0.0;
        }

        $targetSatuan = strtolower(trim((string) $satuan));
        $kategori     = $this->barang?->kategori ?? null;
        $details      = is_array($this->stok_detail) ? $this->stok_detail : json_decode($this->stok_detail ?? '[]', true);
        $total        = 0.0;

        if (empty($details)) {
            if (SatuanBarang::kondisiPriority($this->kondisi ?? '') === 99) {
                return 0.0;
            }
            $batchSatuan = strtolower(trim((string) ($this->satuan ?? '')));
            if ($batchSatuan !== '') {
                $multiplier = SatuanKonversi::getMultiplier($kategori, $batchSatuan, $targetSatuan);
                if ($multiplier !== null && $multiplier > 0) {
                    $total += (float) $this->stok * $multiplier;
                }
            }
            return $this->roundQty($total);
        }

        foreach ($details as $item) {
            $kondisi    = $item['kondisi'] ?? '';
            $itemSatuan = strtolower(trim((string) ($item['satuan'] ?? '')));
            $itemStok   = (float) ($item['stok'] ?? 0);

            if ($itemStok <= 1e-7 || $itemSatuan === '' || SatuanBarang::kondisiPriority($kondisi) === 99) {
                continue;
            }

            $multiplier = SatuanKonversi::getMultiplier($kategori, $itemSatuan, $targetSatuan);
            if ($multiplier !== null && $multiplier > 0) {
                $total += $itemStok * $multiplier;
            }
        }

        return $this->roundQty($total);
    }

    /**
     * Mengurangi stok dalam batch ini (FIFO kondisi internal, mendukung desimal & konversi otomatis).
     * Mengembalikan daftar alokasi pengurangan agar pengembalian bisa diarahkan ke batch & satuan asalnya.
     */
    public function decrementStokBySatuan($satuan, $jumlah): array
    {
        $targetSatuan = strtolower(trim((string) $satuan));
        $remaining    = (float) $jumlah;
        $kategori     = $this->barang?->kategori ?? null;
        $details      = is_array($this->stok_detail) ? $this->stok_detail : json_decode($this->stok_detail ?? '[]', true);
        $allocations  = [];

        if ($remaining <= 1e-7) {
            return $allocations;
        }

        if (empty($details)) {
            if (SatuanBarang::kondisiPriority($this->kondisi ?? '') !== 99) {
                $batchSatuan = strtolower(trim((string) ($this->satuan ?? '')));
                $multiplier  = $batchSatuan !== '' ? SatuanKonversi::getMultiplier($kategori, $batchSatuan, $targetSatuan) : null;

                if ($multiplier !== null && $multiplier > 0 && (float) $this->stok > 1e-7) {
                    $availTarget   = (float) $this->stok * $multiplier;
                    $takeTarget    = min($availTarget, $remaining);
                    $takeOriginal  = min((float) $this->stok, $this->roundQty($takeTarget / $multiplier));
                    $this->stok    = $this->roundQty((float) $this->stok - $takeOriginal);

                    $allocations[] = [
                        'batch_id'       => $this->id,
                        'batch_no'       => $this->batch_no,
                        'satuan_asal'    => $batchSatuan,
                        'kondisi_asal'   => $this->kondisi ?? 'Tersegel',
                        'jumlah_asal'    => $takeOriginal,
                        'satuan_diminta' => $targetSatuan,
                        'jumlah_diminta' => $this->roundQty($takeTarget),
                    ];
                }
            }

            $this->save();
            return $allocations;
        }

        // Urutkan indeks item berdasarkan prioritas FIFO kondisi (terbuka dulu sebelum tersegel)
        $indices = array_keys($details);
        usort($indices, function ($idxA, $idxB) use ($details) {
            $prioA = SatuanBarang::kondisiPriority($details[$idxA]['kondisi'] ?? '');
            $prioB = SatuanBarang::kondisiPriority($details[$idxB]['kondisi'] ?? '');
            return $prioA <=> $prioB;
        });

        foreach ($indices as $idx) {
            if ($remaining <= 1e-7) {
                break;
            }

            $item       = $details[$idx];
            $kondisi    = $item['kondisi'] ?? '';
            $itemSatuan = strtolower(trim((string) ($item['satuan'] ?? '')));
            $itemStok   = (float) ($item['stok'] ?? 0);

            if ($itemStok <= 1e-7 || $itemSatuan === '' || SatuanBarang::kondisiPriority($kondisi) === 99) {
                continue;
            }

            $multiplier = SatuanKonversi::getMultiplier($kategori, $itemSatuan, $targetSatuan);
            if ($multiplier === null || $multiplier <= 0) {
                continue;
            }

            $availableRequested = $itemStok * $multiplier;
            if ($availableRequested <= 1e-7) {
                continue;
            }

            $takeRequested = min($availableRequested, $remaining);
            $takeOriginal  = min($itemStok, $this->roundQty($takeRequested / $multiplier));

            if ($takeOriginal <= 1e-7 && $takeRequested > 1e-7) {
                // Handle very high multiplier ratios without dropping micro-deductions below 1e-6
                $takeOriginal = round($takeRequested / $multiplier, 6);
            }

            $newItemStok = $this->roundQty($itemStok - $takeOriginal);
            $details[$idx]['stok'] = $newItemStok;

            $remaining = $this->roundQty($remaining - $takeRequested);

            $allocations[] = [
                'batch_id'       => $this->id,
                'batch_no'       => $this->batch_no,
                'satuan_asal'    => $itemSatuan,
                'kondisi_asal'   => $kondisi ?: 'Tersegel',
                'jumlah_asal'    => $takeOriginal,
                'satuan_diminta' => $targetSatuan,
                'jumlah_diminta' => $this->roundQty($takeRequested),
            ];
        }

        // Bersihkan entri 0 agar stok_detail tetap rapi dan hitung ulang total stok batch
        $cleanDetails = [];
        $totalBatch   = 0.0;
        foreach ($details as $item) {
            $s = $this->roundQty((float) ($item['stok'] ?? 0));
            if ($s > 1e-7) {
                $item['stok']   = $s;
                $cleanDetails[] = $item;
                $totalBatch    += $s;
            }
        }

        $this->stok_detail = $cleanDetails;
        $this->stok        = $this->roundQty($totalBatch);
        $this->save();

        return $allocations;
    }

    /**
     * Menambah stok ke dalam batch (saat pengembalian / verifikasi kembali).
     * Jika $preferTargetUnit disediakan (misal satuan asli batch 'karung') dan bisa dikonversi,
     * jumlah pengembalian otomatis dikonversi ke satuan batch tersebut.
     */
    public function incrementStokBySatuan($satuan, $kondisi, $jumlah, ?string $preferTargetUnit = null): array
    {
        $sourceSatuan = strtolower(trim((string) $satuan));
        $addQty       = (float) $jumlah;
        $kategori     = $this->barang?->kategori ?? null;
        $details      = is_array($this->stok_detail) ? $this->stok_detail : json_decode($this->stok_detail ?? '[]', true);

        if ($addQty <= 1e-7) {
            return ['unit' => $sourceSatuan, 'qty' => 0.0];
        }

        // Tentukan satuan target terbaik di batch ini
        $targetUnit = $preferTargetUnit ? strtolower(trim($preferTargetUnit)) : null;
        if (!$targetUnit) {
            if (!empty($details)) {
                $targetUnit = strtolower(trim((string) ($details[0]['satuan'] ?? $sourceSatuan)));
            } elseif (!empty($this->satuan)) {
                $targetUnit = strtolower(trim((string) $this->satuan));
            } else {
                $targetUnit = $sourceSatuan;
            }
        }

        $effectiveUnit = $sourceSatuan;
        $effectiveQty  = $this->roundQty($addQty);

        if ($targetUnit !== '' && $targetUnit !== $sourceSatuan) {
            $mult = SatuanKonversi::getMultiplier($kategori, $sourceSatuan, $targetUnit);
            if ($mult !== null && $mult > 0) {
                $effectiveUnit = $targetUnit;
                $effectiveQty  = $this->roundQty($addQty * $mult);
            }
        }

        if ($effectiveQty <= 1e-7) {
            return ['unit' => $effectiveUnit, 'qty' => 0.0];
        }

        // Batch tanpa stok_detail
        if (empty($details) && !empty($this->satuan)) {
            $this->stok = $this->roundQty((float) $this->stok + $effectiveQty);
            if (!empty($kondisi)) {
                // Jika dikembalikan kondisi berbeda dan sebelumnya kosong, simpan di stok_detail agar akurat
                $this->stok_detail = [[
                    'kondisi' => $kondisi,
                    'satuan'  => $effectiveUnit,
                    'stok'    => $this->stok,
                ]];
            }
            $this->save();
            return ['unit' => $effectiveUnit, 'qty' => $effectiveQty];
        }

        $found = false;
        foreach ($details as &$item) {
            $itemSatuan  = strtolower(trim((string) ($item['satuan'] ?? '')));
            $itemKondisi = strtolower(trim((string) ($item['kondisi'] ?? '')));
            if ($itemSatuan === $effectiveUnit && $itemKondisi === strtolower(trim((string) $kondisi))) {
                $item['stok'] = $this->roundQty((float) ($item['stok'] ?? 0) + $effectiveQty);
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $details[] = [
                'kondisi' => $kondisi,
                'satuan'  => $effectiveUnit,
                'stok'    => $effectiveQty,
            ];
        }

        $totalStok = 0.0;
        foreach ($details as &$item) {
            $item['stok'] = $this->roundQty((float) ($item['stok'] ?? 0));
            $totalStok += $item['stok'];
        }
        unset($item);

        $this->stok_detail = array_values($details);
        $this->stok        = $this->roundQty($totalStok);
        $this->save();

        return ['unit' => $effectiveUnit, 'qty' => $effectiveQty];
    }
}
