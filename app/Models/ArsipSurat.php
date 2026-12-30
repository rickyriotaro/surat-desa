<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipSurat extends Model
{
    protected $table = 'arsip_surat';
    protected $primaryKey = 'id_arsip';
    public $timestamps = false;

    protected $fillable = [
        'id_permohonan', 'id_user', 'nomor_surat', 'tahun', 'urutan',
        'file_surat', 'hash_file', 'tanggal_terbit', 'tanggal_cetak',
    ];
    protected $casts = ['tanggal_terbit' => 'datetime', 'tanggal_cetak' => 'datetime'];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanSurat::class, 'id_permohonan', 'id_permohonan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function namaUnduhan(): string
    {
        return 'Surat '.preg_replace('/[^A-Za-z0-9]+/', '-', $this->nomor_surat).'.pdf';
    }
}
