<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $table = 'jenis_surat';
    protected $primaryKey = 'id_jenis';
    public $timestamps = false;

    protected $fillable = ['nama_jenis', 'kode_template', 'kode_nomor', 'deskripsi', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    /** Isian tambahan untuk jenis surat ini, misalnya nama usaha. */
    public function isianTambahan(): array
    {
        return config('surat.template.'.$this->kode_template, []);
    }
}
