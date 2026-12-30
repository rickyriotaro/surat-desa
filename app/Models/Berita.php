<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Berita, pengumuman, dan kegiatan desa yang tampil di website. */
class Berita extends Model
{
    public const KATEGORI = ['Berita', 'Pengumuman', 'Kegiatan'];

    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;

    protected $fillable = ['judul', 'kategori', 'isi', 'terbit'];
    protected $casts = ['terbit' => 'boolean', 'tanggal_terbit' => 'datetime'];

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('terbit', true)->orderByDesc('tanggal_terbit')->orderByDesc('id_berita');
    }

    public function ringkasan(int $panjang = 150): string
    {
        $teks = Str::squish($this->isi);

        return mb_strlen($teks) <= $panjang ? $teks : rtrim(mb_substr($teks, 0, $panjang), ' .,;:').'...';
    }

    public static function buatSlug(string $judul): string
    {
        $dasar = Str::limit(Str::slug($judul), 150, '') ?: 'berita';
        $slug = $dasar;
        for ($i = 2; self::where('slug', $slug)->exists(); $i++) {
            $slug = "{$dasar}-{$i}";
        }

        return $slug;
    }
}
