<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AktivitasGudang extends Model
{
    protected $connection = 'mysql';

    protected $guarded = [];

    protected $casts = [
        'jumlah'       => 'float',
        'stok_sebelum' => 'float',
        'stok_sesudah' => 'float',
    ];

    protected static bool $ledgerSchemaChecked = false;
    protected static ?array $ledgerColumnCache = null;

    /**
     * Pastikan kolom kartu stok (kode_barang, batch_no, referensi, stok_sebelum, stok_sesudah)
     * tersedia bahkan di hosting yang belum menjalankan php artisan migrate / import SQL.
     */
    public static function ensureLedgerSchema(): void
    {
        if (self::$ledgerSchemaChecked) {
            return;
        }
        // Jangan pernah menjalankan ALTER TABLE (DDL) di dalam transaksi MySQL aktif (mencegah implicit commit -> "There is no active transaction").
        try {
            if (\Illuminate\Support\Facades\DB::connection('mysql')->transactionLevel() > 0) {
                return;
            }
        } catch (\Throwable $e) {
        }
        self::$ledgerSchemaChecked = true;

        try {
            $schema = Schema::connection('mysql');
            if (!$schema->hasTable('aktivitas_gudangs')) {
                return;
            }

            $missing = [];
            foreach (['kode_barang', 'batch_no', 'referensi', 'stok_sebelum', 'stok_sesudah'] as $col) {
                if (!$schema->hasColumn('aktivitas_gudangs', $col)) {
                    $missing[] = $col;
                }
            }

            if (!empty($missing)) {
                $schema->table('aktivitas_gudangs', function (Blueprint $table) use ($missing) {
                    if (in_array('kode_barang', $missing, true)) {
                        $table->string('kode_barang', 50)->nullable()->after('barang_id');
                    }
                    if (in_array('batch_no', $missing, true)) {
                        $table->string('batch_no', 50)->nullable()->after('nama_barang');
                    }
                    if (in_array('referensi', $missing, true)) {
                        $table->string('referensi', 100)->nullable()->after('satuan');
                    }
                    if (in_array('stok_sebelum', $missing, true)) {
                        $table->decimal('stok_sebelum', 20, 6)->nullable()->after('referensi');
                    }
                    if (in_array('stok_sesudah', $missing, true)) {
                        $table->decimal('stok_sesudah', 20, 6)->nullable()->after('stok_sebelum');
                    }
                });
                self::$ledgerColumnCache = null;
            }
        } catch (\Throwable $e) {
            // Abaikan jika hak DDL DB terbatas; insert tetap aman via supportedLedgerColumns()
        }
    }

    public static function supportedLedgerColumns(): array
    {
        if (self::$ledgerColumnCache !== null) {
            return self::$ledgerColumnCache;
        }

        $cols = ['kode_barang', 'batch_no', 'referensi', 'stok_sebelum', 'stok_sesudah'];
        $map  = [];
        try {
            $schema = Schema::connection('mysql');
            foreach ($cols as $col) {
                $map[$col] = $schema->hasColumn('aktivitas_gudangs', $col);
            }
        } catch (\Throwable $e) {
            foreach ($cols as $col) {
                $map[$col] = false;
            }
        }

        return self::$ledgerColumnCache = $map;
    }

    const MUTASI_MASUK   = 'masuk';
    const MUTASI_KELUAR  = 'keluar';
    const MUTASI_NETRAL  = 'netral';

    const MODUL_BARANG     = 'barang';
    const MODUL_BATCH      = 'batch';
    const MODUL_SATUAN     = 'satuan';
    const MODUL_KONVERSI   = 'konversi';
    const MODUL_PERMINTAAN = 'permintaan';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function getAksiLabelAttribute(): string
    {
        return match ($this->aksi) {
            'tambah'            => 'Tambah Data',
            'edit'              => 'Ubah Data',
            'hapus'             => 'Hapus Data',
            'hapus_batch'       => 'Hapus Batch',
            'restock'           => 'Restock / Batch Baru',
            'ajukan'            => 'Ajukan Permintaan',
            'approve'           => 'Disetujui (Approval)',
            'tolak', 'reject'   => 'Ditolak',
            'eskalasi'          => 'Eskalasi Otomatis',
            'pengambilan'       => 'Serah Terima / Pengambilan',
            'reschedule'        => 'Jadwal Ulang',
            'batalkan'          => 'Dibatalkan',
            'lapor_kembali'     => 'Lapor Pengembalian',
            'verifikasi_kembali'=> 'Verifikasi Pengembalian',
            'tolak_kembali'     => 'Bukti Pengembalian Ditolak',
            'selesai'           => 'Permintaan Selesai',
            default             => ucfirst(str_replace('_', ' ', $this->aksi ?? '-')),
        };
    }

    public function getPelakuLabelAttribute(): string
    {
        $role = $this->user_role ? match ($this->user_role) {
            'kepala_divisi'     => 'Kepala Divisi Operasional',
            'kepala_departemen' => 'Kepala Departemen General Affair',
            'pic_gudang'        => 'PIC Gudang',
            'web_admin'         => 'Web Admin',
            'pimpinan'          => 'Pimpinan',
            'agronom'           => 'Agronom',
            default             => ucfirst($this->user_role),
        } : null;

        return $role ? "{$this->user_name} ({$role})" : $this->user_name;
    }
}
