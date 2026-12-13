<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('barang_batches')) {
            Schema::table('barang_batches', function (Blueprint $table) {
                $table->decimal('stok', 28, 12)->default(0)->change();
            });
        }

        if (Schema::hasTable('permintaan_barangs')) {
            Schema::table('permintaan_barangs', function (Blueprint $table) {
                $table->decimal('jumlah', 28, 12)->change();
                $table->decimal('jumlah_dikembalikan', 28, 12)->nullable()->change();
            });
        }

        if (Schema::hasTable('satuan_konversis')) {
            Schema::table('satuan_konversis', function (Blueprint $table) {
                $table->decimal('multiplier', 32, 16)->change();
            });
        }

        if (Schema::hasTable('aktivitas_gudangs')) {
            Schema::table('aktivitas_gudangs', function (Blueprint $table) {
                $table->decimal('jumlah', 28, 12)->nullable()->change();
                if (Schema::hasColumn('aktivitas_gudangs', 'stok_sebelum')) {
                    $table->decimal('stok_sebelum', 28, 12)->nullable()->change();
                }
                if (Schema::hasColumn('aktivitas_gudangs', 'stok_sesudah')) {
                    $table->decimal('stok_sesudah', 28, 12)->nullable()->change();
                }
            });
        }
    }

    public function down(): void
    {
        // Pertahankan presisi desimal mikro saat rollback untuk menghindari pemotongan data aktif.
    }
};
