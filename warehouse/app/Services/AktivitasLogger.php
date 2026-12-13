<?php

namespace App\Services;

use App\Models\AktivitasGudang;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AktivitasLogger
{
    /**
     * Catat jejak audit atau mutasi stok ke tabel aktivitas_gudangs.
     */
    public static function catat(
        string $modul,
        string $aksi,
        string $keterangan,
        string $tipe_mutasi = AktivitasGudang::MUTASI_NETRAL,
        ?int $barang_id = null,
        ?string $nama_barang = null,
        ?float $jumlah = null,
        ?string $satuan = null,
        ?string $kode_barang = null,
        ?string $batch_no = null,
        ?float $stok_sebelum = null,
        ?float $stok_sesudah = null,
        ?string $referensi = null
    ): void {
        AktivitasGudang::ensureLedgerSchema();
        $user = Auth::user();

        if ($barang_id && $kode_barang === null) {
            try {
                $kode_barang = Barang::where('id', $barang_id)->value('kode_barang');
            } catch (\Throwable $e) {
            }
        }

        $payload = [
            'user_id'     => $user?->id,
            'user_name'   => $user?->name ?? 'Sistem',
            'user_role'   => $user?->role,
            'modul'       => $modul,
            'aksi'        => $aksi,
            'tipe_mutasi' => $tipe_mutasi,
            'barang_id'   => $barang_id,
            'nama_barang' => $nama_barang,
            'jumlah'      => $jumlah !== null ? round((float) $jumlah, 12) : null,
            'satuan'      => $satuan,
            'keterangan'  => $keterangan,
            'ip_address'  => Request::ip(),
        ];

        $supported = AktivitasGudang::supportedLedgerColumns();
        if (!empty($supported['kode_barang'])) {
            $payload['kode_barang'] = $kode_barang;
        }
        if (!empty($supported['batch_no'])) {
            $payload['batch_no'] = $batch_no;
        }
        if (!empty($supported['referensi'])) {
            $payload['referensi'] = $referensi;
        }
        if (!empty($supported['stok_sebelum'])) {
            $payload['stok_sebelum'] = $stok_sebelum !== null ? round(max(0.0, (float) $stok_sebelum), 12) : null;
        }
        if (!empty($supported['stok_sesudah'])) {
            $payload['stok_sesudah'] = $stok_sesudah !== null ? round(max(0.0, (float) $stok_sesudah), 12) : null;
        }

        AktivitasGudang::create($payload);
    }
}
