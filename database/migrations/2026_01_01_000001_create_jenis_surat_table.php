<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id('id_jenis');
            $table->string('nama_jenis', 100);
            $table->string('kode_template', 50)->unique();
            $table->string('kode_nomor', 20);
            $table->string('deskripsi', 255)->nullable();
            $table->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
