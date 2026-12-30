<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Data wajib: jenis surat, data desa, dan akun pertama. Aman dijalankan ulang. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $jenis = [
            ['domisili', 'Surat Keterangan Domisili', '470', 'Bukti tempat tinggal untuk sekolah, bank, atau pekerjaan.'],
            ['usaha', 'Surat Keterangan Usaha', '503', 'Bukti punya usaha untuk pinjaman, bantuan, atau izin.'],
            ['pengantar', 'Surat Pengantar', '474', 'Pengantar dari desa untuk mengurus keperluan di instansi lain.'],
        ];
        foreach ($jenis as [$template, $nama, $kode, $deskripsi]) {
            JenisSurat::firstOrCreate(['kode_template' => $template], [
                'nama_jenis' => $nama, 'kode_nomor' => $kode, 'deskripsi' => $deskripsi, 'aktif' => true,
            ]);
        }

        foreach (Pengaturan::BAWAAN as $kunci => $nilai) {
            Pengaturan::firstOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        foreach (['admin' => 'Admin Desa', 'operator' => 'Operator Desa'] as $role => $nama) {
            if (User::where('username', $role)->exists()) {
                continue;
            }
            $password = config("surat.password_awal.{$role}");
            if (! $password) {
                $password = Str::password(14, symbols: false);
                $this->command?->warn("Password awal {$role}: {$password}");
            }
            User::create(['nama' => $nama, 'username' => $role, 'password' => $password, 'role' => $role, 'aktif' => true]);
        }
    }
}
