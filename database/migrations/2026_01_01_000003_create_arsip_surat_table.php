<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_surat', function (Blueprint $table) {
            $table->id('id_arsip');
            $table->foreignId('id_permohonan')->unique()->constrained('permohonan_surat', 'id_permohonan')->restrictOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->string('nomor_surat', 100)->unique();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('urutan');
            $table->string('file_surat', 150);
            $table->char('hash_file', 64); // SHA-256, untuk mengecek file tidak diubah
            $table->dateTime('tanggal_terbit')->index();
            $table->dateTime('tanggal_cetak')->nullable();
            $table->unique(['tahun', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_surat');
    }
};
