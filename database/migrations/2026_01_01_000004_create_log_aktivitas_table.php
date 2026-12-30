<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id('id_log');
            // Boleh kosong karena warga tidak punya akun.
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_permohonan')->nullable()->constrained('permohonan_surat', 'id_permohonan')->restrictOnDelete();
            $table->string('aktivitas', 50)->index();
            $table->string('keterangan', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('perangkat', 255)->nullable();
            $table->dateTime('waktu_log')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
