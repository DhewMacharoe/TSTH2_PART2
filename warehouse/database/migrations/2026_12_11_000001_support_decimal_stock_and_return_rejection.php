<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('barang_batches')) {
            Schema::table('barang_batches', function (Blueprint $table) {
                $table->decimal('stok', 20, 6)->default(0)->change();
            });
        }

        if (Schema::hasTable('permintaan_barangs')) {
            Schema::table('permintaan_barangs', function (Blueprint $table) {
                $table->decimal('jumlah', 20, 6)->change();
                $table->decimal('jumlah_dikembalikan', 20, 6)->nullable()->change();

                if (!Schema::hasColumn('permintaan_barangs', 'satuan_dikembalikan')) {
                    $table->string('satuan_dikembalikan', 50)->nullable()->after('jumlah_dikembalikan');
                }
                if (!Schema::hasColumn('permintaan_barangs', 'batch_alokasi')) {
                    $table->text('batch_alokasi')->nullable()->after('satuan_dikembalikan');
                }
                if (!Schema::hasColumn('permintaan_barangs', 'alasan_penolakan_pengembalian')) {
                    $table->text('alasan_penolakan_pengembalian')->nullable()->after('foto_pengembalian');
                }
            });
        }

        if (Schema::hasTable('satuan_konversis')) {
            Schema::table('satuan_konversis', function (Blueprint $table) {
                $table->decimal('multiplier', 24, 10)->change();
            });
        }

        if (Schema::hasTable('aktivitas_gudangs')) {
            Schema::table('aktivitas_gudangs', function (Blueprint $table) {
                $table->decimal('jumlah', 20, 6)->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('permintaan_barangs')) {
            Schema::table('permintaan_barangs', function (Blueprint $table) {
                foreach (['satuan_dikembalikan', 'batch_alokasi', 'alasan_penolakan_pengembalian'] as $col) {
                    if (Schema::hasColumn('permintaan_barangs', $col)) {
                        $table->dropColumn($col);
                    }
                }
                $table->integer('jumlah')->change();
                $table->integer('jumlah_dikembalikan')->nullable()->change();
            });
        }

        if (Schema::hasTable('barang_batches')) {
            Schema::table('barang_batches', function (Blueprint $table) {
                $table->integer('stok')->default(0)->change();
            });
        }

        if (Schema::hasTable('satuan_konversis')) {
            Schema::table('satuan_konversis', function (Blueprint $table) {
                $table->decimal('multiplier', 10, 2)->change();
            });
        }

        if (Schema::hasTable('aktivitas_gudangs')) {
            Schema::table('aktivitas_gudangs', function (Blueprint $table) {
                $table->double('jumlah')->nullable()->change();
            });
        }
    }
};
