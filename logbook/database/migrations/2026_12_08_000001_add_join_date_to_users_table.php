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
        $schema = Schema::connection('mysql_auth');

        if ($schema->hasTable('users') && !$schema->hasColumn('users', 'join_date')) {
            $schema->table('users', function (Blueprint $table) {
                if (Schema::connection('mysql_auth')->hasColumn('users', 'join_year')) {
                    $table->date('join_date')->nullable()->after('join_year');
                } else {
                    $table->date('join_date')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $schema = Schema::connection('mysql_auth');

        if ($schema->hasTable('users') && $schema->hasColumn('users', 'join_date')) {
            $schema->table('users', function (Blueprint $table) {
                $table->dropColumn('join_date');
            });
        }
    }
};
