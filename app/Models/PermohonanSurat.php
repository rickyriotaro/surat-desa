<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PermohonanSurat extends Model
{
    public const MENUNGGU = 'Menunggu';
    public const SELESAI = 'Selesai';
    public const DITOLAK = 'Ditolak';
    public const SEMUA_STATUS = [self::MENUNGGU, self::SELESAI, self::DITOLAK];

    // Tanpa huruf/angka yang mirip (0/O, 1/I/L) supaya tidak salah catat.
    private const HURUF = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    protected $table = 'permohonan_surat';
    protected $primaryKey = 'id_permohonan';
    public $timestamps = false;

    // Status, verifikator, dan nomor referensi sengaja tidak ada di sini
    // supaya tidak bisa diisi lewat form (SR-05, SR-11).
    protected $fillable = [
        'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama',
        'pekerjaan', 'alamat', 'no_hp', 'keperluan', 'data_tambahan',
    ];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'alamat' => 'encrypted',
            'no_hp' => 'encrypted',
            'data_tambahan' => 'array',
            'tanggal_lahir' => 'date',
            'tanggal_verifikasi' => 'datetime',
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'id_jenis', 'id_jenis');
    }

    public function arsip(): HasOne
    {
        return $this->hasOne(ArsipSurat::class, 'id_permohonan', 'id_permohonan');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_verifikator', 'id_user');
    }

    public function menunggu(): bool
    {
        return $this->status === self::MENUNGGU;
    }

    /** NIK dengan bagian tengah disamarkan, untuk daftar dan log. */
    public function nikSamar(): string
    {
        return substr($this->nik, 0, 4).str_repeat('*', 8).substr($this->nik, -4);
    }

    /** SR-07: nomor acak, jadi tidak bisa ditebak dari nomor sebelumnya. */
    public static function buatNomorReferensi(): string
    {
        do {
            $acak = '';
            for ($i = 0; $i < 12; $i++) {
                $acak .= self::HURUF[random_int(0, strlen(self::HURUF) - 1)];
            }
            $nomor = 'TL-'.implode('-', str_split($acak, 4));
        } while (self::where('nomor_referensi', $nomor)->exists());

        return $nomor;
    }
}
