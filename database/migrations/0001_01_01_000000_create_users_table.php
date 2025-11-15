<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        // === Tabel Users ===
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Primary Key (auto increment)
            $table->string('name'); // Nama user
            $table->string('email')->unique(); // Email unik
            $table->timestamp('email_verified_at')->nullable(); // Waktu verifikasi email (opsional)
            $table->string('password'); // Password terenkripsi (bcrypt)
            $table->rememberToken(); // Token "remember me"
            $table->timestamps(); // created_at & updated_at
        });

        // === Tabel Reset Password ===
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // === Tabel Sessions ===
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();

            // Opsional: hubungan foreign key (tidak wajib, tapi bagus untuk integritas data)
            // Jika kamu ingin tambahkan, uncomment baris berikut:
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Undo migration (rollback).
     */
    public function down(): void
    {
        // Urutan drop disesuaikan dengan relasi (jika ada)
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
