# Sistem pelayanan surat Desa Teluk Lancar

Warga mengajukan surat tanpa login, operator memeriksa, sistem membuat PDF, dan surat otomatis masuk arsip.
Dibuat dengan Laravel 12, PHP 8.2 ke atas, MySQL 8, dan Dompdf.

## Menjalankan di laptop

1. Nyalakan MySQL di Laragon.
2. Buka terminal di folder ini, lalu jalankan `php artisan serve`.
3. Buka http://127.0.0.1:8000. Halaman petugas ada di http://127.0.0.1:8000/masuk.

Username awal: `admin` dan `operator`. Password awalnya ada di file `.env`, baris `ADMIN_PASSWORD_AWAL` dan `OPERATOR_PASSWORD_AWAL`.
Ganti password lewat menu akun, lalu kosongkan kedua baris itu.

Admin lupa password: `php artisan petugas:reset-password admin`. Operator lupa password: admin menggantinya di menu Operator.

## Halaman sesuai rancangan di laporan

| Gambar di laporan | Halaman |
|---|---|
| 3.10 Beranda, dengan berita dan menu cepat | `/` |
| 3.11 Formulir dan nomor referensi | `/ajukan` |
| 3.12 Cek status | `/cek-status` |
| 3.13 Login | `/masuk` |
| 3.14 Dashboard | `/petugas` |
| 3.15 Detail verifikasi | Data pengajuan, lalu Periksa |
| 3.16 Cetak surat | `/petugas/cetak` |
| 3.17 Arsip surat | `/petugas/arsip` |
| 3.18 Log aktivitas | `/petugas/log` |

Halaman Layanan, Berita, Profil desa, dan Kontak ada di menu atas.

## Memasang dari nol di komputer lain

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buat dulu database `surat_desa` dan isi `DB_USERNAME` serta `DB_PASSWORD` di `.env`.
Data warga palsu dan berita contoh untuk demo: `php artisan db:seed --class=DemoSeeder`.

Untuk mengosongkan semua data sebelum dipakai sungguhan: `php artisan migrate:fresh --seed`.
**Perintah ini menghapus seluruh isi database.** Hapus juga isi `storage/app/private/surat` dan `storage/app/private/berita`.

## Alur

1. Warga memilih jenis surat dan mengisi formulir.
2. Sistem memvalidasi, menyimpan dengan status **Menunggu**, dan memberi nomor referensi acak.
3. Operator membuka detail, bisa mengoreksi data dan melihat pratinjau.
4. Disetujui: nomor surat dan PDF dibuat, status **Selesai**, surat masuk arsip. Ditolak: status **Ditolak** beserta alasannya.
5. Warga cek status dengan NIK dan nomor referensi, lalu mengunduh PDF.

## Hak akses (Tabel 3.7)

| Peran | Bisa |
|---|---|
| Warga | Mengajukan, cek status, mengunduh surat sendiri |
| Operator | Memeriksa, mengoreksi, menyetujui, menolak, mencetak, membuka arsip |
| Admin | Mengelola operator, berita desa, dashboard, log aktivitas, data desa, jenis surat |

Admin tidak bisa membuka data warga. Kalau admin juga boleh memverifikasi, ubah `ADMIN_BISA_VERIFIKASI=true` di `.env`.

## Letak penerapan kebutuhan keamanan

| Kode | Penerapan | File |
|---|---|---|
| SR-01 | NIK 16 angka, dicek di browser dan server | `resources/views/komponen/data-pemohon.blade.php`, `app/Http/Requests/PermohonanRequest.php` |
| SR-02 | Semua query lewat Eloquent dengan binding | `app/Models`, `app/Http/Controllers` |
| SR-03 | Escape `{{ }}` di Blade, tanda `<` dan `>` ditolak, header CSP | `resources/views`, `app/Http/Middleware/SecurityHeaders.php` |
| SR-04 | Peran warga, operator, admin | `app/Providers/AppServiceProvider.php`, `routes/web.php` |
| SR-05 | Tiap rute hanya dibuka untuk peran yang perlu | `routes/web.php` |
| SR-06 | Password di-hash bcrypt | `app/Models/User.php`, `BCRYPT_ROUNDS` di `.env` |
| SR-07 | Nomor referensi acak dan unik | `app/Models/PermohonanSurat.php` |
| SR-08 | Audit trail yang tidak bisa diubah lewat aplikasi | `app/Models/LogAktivitas.php` |
| SR-09 | Keluar otomatis setelah 15 menit diam | `app/Http/Middleware/SesiPetugas.php` |
| SR-10 | Halaman error umum, `APP_DEBUG=false` | `resources/views/errors` |
| SR-11 | Input tidak valid langsung ditolak | `app/Http/Requests/PermohonanRequest.php` |

Tambahan di luar laporan: NIK, alamat, dan nomor HP disimpan terenkripsi; login dikunci 5 menit setelah 5 kali gagal;
cek status dan pengajuan dibatasi per menit; PDF disimpan di folder privat dan dicek hash-nya sebelum dikirim.

## Perbedaan dari rancangan di proposal

- `permohonan_surat` mendapat `nomor_referensi`, tempat dan tanggal lahir, jenis kelamin, agama, pekerjaan, `data_tambahan`, `alasan_penolakan`, dan data verifikator.
- `arsip_surat` mendapat `nomor_surat`, `tahun`, `urutan`, dan `hash_file`.
- `log_aktivitas` mendapat `ip_address`, `perangkat`, dan `id_permohonan`. `id_user` boleh kosong karena warga tidak punya akun.
- Ada tabel baru `pengaturan` untuk data desa dan kop surat, serta `berita` untuk berita, pengumuman, dan kegiatan.
- Status: Menunggu, Selesai, Ditolak.
- Nama boleh memuat titik, koma, petik, dan tanda hubung supaya nama seperti Nur'aini atau gelar tetap bisa ditulis.

Sesuaikan Bab III (ERD, kolom, dan status) dengan daftar ini.

## Menyesuaikan surat

- Kop, kepala desa, logo, dan format nomor: masuk sebagai admin, menu Pengaturan.
- Kalimat dan tata letak: `resources/views/surat`.
- Jenis surat baru: tambah file di `resources/views/surat`, daftarkan isian khususnya di `config/surat.php`, lalu tambah barisnya di `database/seeders/DatabaseSeeder.php` dan jalankan `php artisan db:seed`.

Kalimat surat, kode surat (470, 503, 474), dan format nomor yang sekarang hanya contoh. Cocokkan dengan surat asli desa.

## Tes

`php artisan test` menguji alur surat dan SR-01 sampai SR-11 memakai database sementara, jadi data asli aman.

Untuk OWASP ZAP, scan `http://127.0.0.1:8000` saat `php artisan serve` jalan. Cadangkan database dulu karena ZAP mengirim banyak data sampah.

## Demo lewat ngrok

1. `php artisan serve` di terminal pertama.
2. `ngrok http 8000` di terminal kedua, lalu bagikan alamat https yang muncul.
3. Selesai demo, tekan Ctrl+C di terminal ngrok. Alamatnya langsung mati.

Selama ngrok jalan, siapa pun yang punya alamatnya bisa membuka website ini. Pakai data warga palsu.

## Saat dipasang di hosting

- Arahkan domain ke folder `public`, bukan folder projek.
- Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` memakai https, `SESSION_SECURE_COOKIE=true`.
- Pakai user MySQL khusus, jangan `root` tanpa password.
- **Cadangkan `APP_KEY`.** Kalau hilang atau berubah, NIK, alamat, dan nomor HP yang tersimpan tidak bisa dibaca lagi.
- Cadangkan database dan folder `storage/app/private` secara rutin.
