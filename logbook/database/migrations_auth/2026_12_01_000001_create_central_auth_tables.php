<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Koneksi target: database akun terpusat (mysql_auth).
     */
    protected $connection = 'mysql_auth';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::connection($this->connection)->hasTable('users')) {
            Schema::connection($this->connection)->create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->nullable()->unique();
                $table->string('username')->nullable()->unique();
                $table->string('profile_photo')->nullable();
                $table->date('birth_date')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('asal')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('role', 50)->default('employee');
                $table->boolean('force_logout')->default(false);
                $table->string('divisi')->nullable();
                $table->string('division')->nullable();
                $table->unsignedBigInteger('department_id')->nullable()->index();
                $table->unsignedBigInteger('division_id')->nullable()->index();
                $table->string('employee_code', 20)->nullable()->unique();
                $table->unsignedSmallInteger('join_year')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::connection($this->connection)->hasTable('user_credentials')) {
            Schema::connection($this->connection)->create('user_credentials', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('username')->nullable()->unique();
                $table->string('email')->nullable()->unique();
                $table->timestamps();
            });
        }

        if (!Schema::connection($this->connection)->hasTable('password_reset_tokens')) {
            Schema::connection($this->connection)->create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::connection($this->connection)->hasTable('email_otps')) {
            Schema::connection($this->connection)->create('email_otps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('email');
                $table->string('purpose', 30);
                $table->string('otp_hash');
                $table->string('new_email')->nullable();
                $table->timestamp('expires_at');
                $table->timestamp('last_sent_at')->nullable();
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->index(['email', 'purpose']);
                $table->index(['user_id', 'purpose']);
            });
        }

        if (!Schema::connection($this->connection)->hasTable('sessions')) {
            Schema::connection($this->connection)->create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('sessions');
        Schema::connection($this->connection)->dropIfExists('email_otps');
        Schema::connection($this->connection)->dropIfExists('password_reset_tokens');
        Schema::connection($this->connection)->dropIfExists('user_credentials');
        Schema::connection($this->connection)->dropIfExists('users');
    }
};
