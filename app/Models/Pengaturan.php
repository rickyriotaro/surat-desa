<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Data desa yang tampil di website dan kop surat. */
class Pengaturan extends Model
{
    public const BAWAAN = [
        'nama_desa' => 'Teluk Lancar',
        'kecamatan' => 'Bantan',
        'kabupaten' => 'Bengkalis',
        'provinsi' => 'Riau',
        'alamat_kantor' => '',
        'kode_pos' => '',
        'telepon' => '',
        'email' => '',
        'jam_layanan' => '',
        'kepala_desa' => '',
        'format_nomor' => '{kode}/{urut}/DS-TL/{bulan}/{tahun}',
        'profil' => '',
        'logo' => '',
    ];

    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['kunci', 'nilai'];

    public static function semua(): array
    {
        $isi = self::whereIn('kunci', array_keys(self::BAWAAN))->pluck('nilai', 'kunci')->all();

        return array_merge(self::BAWAAN, array_map('strval', $isi));
    }

    public static function simpanSemua(array $data): void
    {
        foreach (array_intersect_key($data, self::BAWAAN) as $kunci => $nilai) {
            self::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        }
    }
}
