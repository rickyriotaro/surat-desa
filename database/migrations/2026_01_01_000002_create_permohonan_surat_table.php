<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_surat', function (Blueprint $table) {
            $table->id('id_permohonan');
            $table->string('nomor_referensi', 20)->unique(); // SR-07
            $table->foreignId('id_jenis')->constrained('jenis_surat', 'id_jenis')->restrictOnDelete();

            // Kolom bertipe text di bawah ini disimpan terenkripsi.
            $table->text('nik');
            $table->string('nama', 100);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 20);
            $table->string('agama', 50);
            $table->string('pekerjaan', 100);
            $table->text('alamat');
            $table->text('no_hp');
            $table->string('keperluan', 255);
            $table->json('data_tambahan')->nullable();

            $table->string('status', 20)->default('Menunggu')->index();
            $table->string('alasan_penolakan', 500)->nullable();
            $table->foreignId('id_verifikator')->nullable()->constrained('users', 'id_user')->restrictOnDelete();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->dateTime('tanggal_pengajuan')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_surat');
    }
};
