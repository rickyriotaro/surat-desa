<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use LogicException;

/** SR-08: audit trail. Catatan hanya bisa ditambah, tidak bisa diubah atau dihapus. */
class LogAktivitas extends Model
{
    public const AKTIVITAS = [
        'Login', 'Login gagal', 'Logout', 'Sesi habis', 'Pengajuan surat',
        'Lihat data', 'Ubah data', 'Setujui surat', 'Tolak surat',
        'Cetak surat', 'Unduh surat', 'File arsip rusak', 'Kelola operator',
        'Kelola berita', 'Ubah pengaturan', 'Ganti password',
    ];

    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'id_permohonan', 'aktivitas', 'keterangan',
        'ip_address', 'perangkat', 'waktu_log',
    ];
    protected $casts = ['waktu_log' => 'datetime'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Log aktivitas tidak boleh diubah.'));
        static::deleting(fn () => throw new LogicException('Log aktivitas tidak boleh dihapus.'));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public static function catat(string $aktivitas, ?string $keterangan = null, ?PermohonanSurat $permohonan = null, ?User $user = null): void
    {
        self::create([
            'id_user' => ($user ?? auth()->user())?->id_user,
            'id_permohonan' => $permohonan?->id_permohonan,
            'aktivitas' => $aktivitas,
            'keterangan' => $keterangan === null ? null : Str::limit($keterangan, 490),
            'ip_address' => request()->ip(),
            'perangkat' => Str::limit((string) request()->userAgent(), 250),
            'waktu_log' => now(),
        ]);
    }
}
