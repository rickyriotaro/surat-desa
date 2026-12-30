<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\PermohonanSurat;
use App\Models\User;
use App\Services\PenerbitSurat;
use Illuminate\Database\Seeder;

/** Data warga PALSU untuk demo. Jangan dijalankan di sistem yang sudah dipakai desa. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(BeritaContohSeeder::class);

        $operator = User::where('username', 'operator')->firstOrFail();
        $warga = [
            ['Contoh Warga Satu', 'domisili', 'Persyaratan melamar pekerjaan', [], 'selesai'],
            ['Contoh Warga Dua', 'usaha', 'Pengajuan pinjaman modal', ['nama_usaha' => 'Warung Contoh', 'bidang_usaha' => 'Perdagangan', 'alamat_usaha' => 'Jl. Contoh No. 2'], 'selesai'],
            ['Contoh Warga Tiga', 'pengantar', 'Mengurus dokumen kependudukan', ['tujuan_surat' => 'Dinas Contoh'], 'ditolak'],
            ['Contoh Warga Empat', 'domisili', 'Pendaftaran sekolah anak', [], 'menunggu'],
            ['Contoh Warga Lima', 'usaha', 'Pengajuan bantuan usaha', ['nama_usaha' => 'Bengkel Contoh', 'bidang_usaha' => 'Jasa', 'alamat_usaha' => 'Jl. Contoh No. 5'], 'menunggu'],
        ];

        foreach ($warga as $i => [$nama, $template, $keperluan, $tambahan, $hasil]) {
            $p = new PermohonanSurat([
                'nik' => '000000000000000'.($i + 1), // bukan NIK sungguhan
                'nama' => $nama, 'tempat_lahir' => 'Bengkalis', 'tanggal_lahir' => '1990-01-0'.($i + 1),
                'jenis_kelamin' => $i % 2 ? 'Perempuan' : 'Laki-laki', 'agama' => 'Islam',
                'pekerjaan' => 'Wiraswasta', 'alamat' => 'Jl. Contoh No. '.($i + 1).', RT 001 RW 001',
                'no_hp' => '08000000000'.$i, 'keperluan' => $keperluan, 'data_tambahan' => $tambahan ?: null,
            ]);
            $p->id_jenis = JenisSurat::where('kode_template', $template)->value('id_jenis');
            $p->nomor_referensi = PermohonanSurat::buatNomorReferensi();
            $p->status = PermohonanSurat::MENUNGGU;
            $p->tanggal_pengajuan = now()->subHours(30 - $i * 5);
            $p->save();

            if ($hasil === 'selesai') {
                app(PenerbitSurat::class)->terbitkan($p, $operator);
            } elseif ($hasil === 'ditolak') {
                $p->status = PermohonanSurat::DITOLAK;
                $p->alasan_penolakan = 'NIK tidak sesuai dengan data kependudukan desa.';
                $p->id_verifikator = $operator->id_user;
                $p->tanggal_verifikasi = now();
                $p->save();
            }
        }
    }
}
