<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id('media_id');

            $table->foreignId('mahasiswa_id')
                  ->constrained('mahasiswa', 'mahasiswa_id')
                  ->cascadeOnDelete();

            $table->foreignId('kategori_id')
                  ->constrained('kategori', 'kategori_id')
                  ->cascadeOnDelete();

            $table->string('judul');
            $table->text('deskripsi');
            $table->string('judul_penelitian');
            $table->year('tahun_terbit');
            $table->string('link_media');
            $table->string('gambar_cover');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};