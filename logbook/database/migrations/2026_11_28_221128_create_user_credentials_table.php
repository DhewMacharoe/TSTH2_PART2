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
        Schema::create('user_credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('username')->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->timestamps();
        });

        // Populate existing user emails and usernames into user_credentials
        if (Schema::hasTable('users')) {
            $users = \Illuminate\Support\Facades\DB::table('users')->get();
            foreach ($users as $u) {
                \Illuminate\Support\Facades\DB::table('user_credentials')->insert([
                    'user_id' => $u->id,
                    'email' => $u->email,
                    'username' => $u->username ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_credentials');
    }
};
