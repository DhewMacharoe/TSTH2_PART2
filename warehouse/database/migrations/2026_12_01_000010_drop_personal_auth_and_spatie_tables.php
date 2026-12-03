<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus semua foreign key yang mengarah ke tabel `users` di database personal warehouse/gudang,
     * lalu hapus tabel autentikasi, session, dan Spatie dari database personal
     * karena semuanya kini terpusat di database `mysql_auth`.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        $tablesWithUserFks = [
            'permintaan_barangs',
            'obrolan_permintaan',
            'baca_obrolan',
            'baca_obrolan_divisi',
            'obrolan_divisi',
            'satuan_barangs',
            'kategori_barangs',
            'lokasi_barangs',
        ];

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $dbName = DB::connection()->getDatabaseName();

            foreach ($tablesWithUserFks as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                $constraints = DB::select(
                    "SELECT CONSTRAINT_NAME
                     FROM information_schema.KEY_COLUMN_USAGE
                     WHERE TABLE_SCHEMA = ?
                       AND TABLE_NAME = ?
                       AND REFERENCED_TABLE_NAME = 'users'",
                    [$dbName, $table]
                );

                foreach ($constraints as $fk) {
                    $name = $fk->CONSTRAINT_NAME;
                    DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$name}`");
                }
            }
        }

        $tablesToDrop = [
            'model_has_permissions',
            'model_has_roles',
            'role_has_permissions',
            'roles',
            'permissions',
            'sessions',
            'password_reset_tokens',
            'users',
        ];

        Schema::disableForeignKeyConstraints();
        foreach ($tablesToDrop as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Sengaja dikosongkan: tabel akun, session, dan Spatie dikelola oleh database mysql_auth.
    }
};
