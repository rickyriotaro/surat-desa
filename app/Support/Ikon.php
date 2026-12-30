<?php

namespace App\Support;

/** Memuat ikon SVG dari resources/ikon (Lucide, lisensi ISC). */
class Ikon
{
    private static array $isi = [];

    public static function svg(string $nama): string
    {
        return self::$isi[$nama] ??= self::baca($nama);
    }

    private static function baca(string $nama): string
    {
        // Nama ikon hanya ditulis di template, tetapi tetap dibatasi.
        $file = resource_path('ikon/'.basename($nama).'.svg');

        return is_file($file) ? trim((string) file_get_contents($file)) : '';
    }
}
