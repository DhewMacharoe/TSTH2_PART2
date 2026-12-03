<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus semua foreign key yang mengarah ke tabel `users` di database personal logbook,
     * lalu hapus tabel autentikasi, session, OTP, kredensial, dan Spatie dari database personal
     * karena semuanya kini terpusat di database `mysql_auth`.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1. Hapus constraint foreign key yang mereferensikan `users` pada tabel aplikasi logbook
        // Kolom relasi (user_id, reviewed_by, assigned_by, assigned_to, created_by) TETAP DIPERTAHANKAN.
        $tablesWithUserFks = [
            'logbooks',
            'comments',
            'tasks',
            'projects',
            'email_otps',
            'user_credentials',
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

        // 2. Hapus tabel Spatie & autentikasi dari database personal logbook
        $tablesToDrop = [
            'model_has_permissions',
            'model_has_roles',
            'role_has_permissions',
            'roles',
            'permissions',
            'user_credentials',
            'email_otps',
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

    /**
     * Rollback tidak membuat ulang tabel akun personal agar tidak memecah data terpusat.
     */
    public function down(): void
    {
        // Sengaja dikosongkan: tabel akun, session, dan Spatie dikelola oleh database mysql_auth.
    }
};
