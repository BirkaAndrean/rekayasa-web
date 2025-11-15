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
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');           // judul buku
            $table->string('penulis');         // nama penulis
            $table->string('penerbit');        // nama penerbit
            $table->year('tahun_terbit');      // tahun terbit
            $table->string('isbn')->unique();  // kode ISBN unik
            $table->text('deskripsi')->nullable(); // deskripsi opsional
            $table->string('gambar')->nullable();  // nama file gambar sampul
            $table->timestamps();               // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
