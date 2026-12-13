<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('aktivitas_gudangs')) {
            Schema::table('aktivitas_gudangs', function (Blueprint $table) {
                if (!Schema::hasColumn('aktivitas_gudangs', 'kode_barang')) {
                    $table->string('kode_barang', 50)->nullable()->after('barang_id');
                }
                if (!Schema::hasColumn('aktivitas_gudangs', 'batch_no')) {
                    $table->string('batch_no', 50)->nullable()->after('nama_barang');
                }
                if (!Schema::hasColumn('aktivitas_gudangs', 'referensi')) {
                    $table->string('referensi', 100)->nullable()->after('satuan');
                }
                if (!Schema::hasColumn('aktivitas_gudangs', 'stok_sebelum')) {
                    $table->decimal('stok_sebelum', 20, 6)->nullable()->after('referensi');
                }
                if (!Schema::hasColumn('aktivitas_gudangs', 'stok_sesudah')) {
                    $table->decimal('stok_sesudah', 20, 6)->nullable()->after('stok_sebelum');
                }

                $table->index(['tipe_mutasi', 'created_at'], 'idx_akt_mutasi_created');
                $table->index(['barang_id', 'tipe_mutasi', 'created_at'], 'idx_akt_barang_mutasi_created');
                $table->index('kode_barang', 'idx_akt_kode_barang');
            });
        }

        if (Schema::hasTable('permintaan_barangs')) {
            Schema::table('permintaan_barangs', function (Blueprint $table) {
                $table->index(['barang_id', 'status', 'created_at'], 'idx_permintaan_barang_status_created');
            });
        }

        if (Schema::hasTable('barang_batches')) {
            Schema::table('barang_batches', function (Blueprint $table) {
                $table->index(['barang_id', 'stok', 'tanggal_kadaluarsa'], 'idx_batch_barang_stok_exp');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('aktivitas_gudangs')) {
            Schema::table('aktivitas_gudangs', function (Blueprint $table) {
                foreach (['idx_akt_mutasi_created', 'idx_akt_barang_mutasi_created', 'idx_akt_kode_barang'] as $idx) {
                    try {
                        $table->dropIndex($idx);
                    } catch (\Throwable $e) {
                    }
                }
                foreach (['kode_barang', 'batch_no', 'referensi', 'stok_sebelum', 'stok_sesudah'] as $col) {
                    if (Schema::hasColumn('aktivitas_gudangs', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('permintaan_barangs')) {
            Schema::table('permintaan_barangs', function (Blueprint $table) {
                try {
                    $table->dropIndex('idx_permintaan_barang_status_created');
                } catch (\Throwable $e) {
                }
            });
        }

        if (Schema::hasTable('barang_batches')) {
            Schema::table('barang_batches', function (Blueprint $table) {
                try {
                    $table->dropIndex('idx_batch_barang_stok_exp');
                } catch (\Throwable $e) {
                }
            });
        }
    }
};
