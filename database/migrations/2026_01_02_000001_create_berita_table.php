<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id('id_berita');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->string('judul', 150);
            $table->string('slug', 180)->unique();
            $table->string('kategori', 20)->index(); // Berita, Pengumuman, atau Kegiatan
            $table->text('isi');
            $table->string('gambar', 150)->nullable();
            $table->boolean('terbit')->default(true);
            $table->dateTime('tanggal_terbit')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
