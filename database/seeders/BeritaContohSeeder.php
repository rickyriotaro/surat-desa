<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Tulisan contoh untuk demo. Hapus lewat menu Berita desa sebelum dipakai sungguhan. */
class BeritaContohSeeder extends Seeder
{
    public function run(): void
    {
        if (Berita::exists()) {
            return;
        }
        $admin = User::where('role', User::ADMIN)->firstOrFail();
        $isi = [
            ['Pengumuman', 'Contoh pengumuman: surat desa kini bisa diajukan online', "Ini tulisan contoh.\n\nWarga dapat mengajukan surat lewat website tanpa membuat akun. Siapkan KTP, isi formulir, lalu simpan nomor referensi yang muncul.\n\nStatus surat bisa dicek kapan saja di halaman Cek status."],
            ['Kegiatan', 'Contoh kegiatan: gotong royong membersihkan lingkungan', "Ini tulisan contoh.\n\nTulis di sini hari, jam, dan tempat berkumpul, serta alat yang perlu dibawa warga."],
            ['Berita', 'Contoh berita: kabar terbaru dari desa', "Ini tulisan contoh.\n\nAdmin bisa mengganti atau menghapus tulisan ini lewat menu Berita desa."],
        ];
        foreach ($isi as $i => [$kategori, $judul, $teks]) {
            $b = new Berita(['judul' => $judul, 'kategori' => $kategori, 'isi' => $teks, 'terbit' => true]);
            $b->slug = Berita::buatSlug($judul);
            $b->id_user = $admin->id_user;
            $b->tanggal_terbit = now()->subDays($i);
            $b->save();
        }
    }
}
