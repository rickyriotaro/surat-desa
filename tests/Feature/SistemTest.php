<?php

namespace Tests\Feature;

use App\Models\ArsipSurat;
use App\Models\Berita;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Menguji alur surat dan kebutuhan keamanan SR-01 sampai SR-11. */
class SistemTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function data(array $ganti = []): array
    {
        return array_merge([
            'jenis_surat' => 'domisili', 'nik' => '0000000000000001', 'nama' => "Nur'aini Contoh, S.Pd.", 'tempat_lahir' => 'Bengkalis',
            'tanggal_lahir' => '1990-05-17', 'jenis_kelamin' => 'Perempuan', 'agama' => 'Islam', 'pekerjaan' => 'Guru',
            'alamat' => 'Jl. Contoh RT 001 RW 002', 'no_hp' => '0812-3456-7890', 'keperluan' => 'Melamar kerja',
        ], $ganti);
    }

    private function buat(): PermohonanSurat
    {
        $this->post('/ajukan', $this->data())->assertRedirect('/ajukan/berhasil');

        return PermohonanSurat::latest('id_permohonan')->first();
    }

    private function sebagai(string $role): static
    {
        $this->flushSession(); // ganti akun berarti sesi baru

        return $this->actingAs(User::where('username', $role)->first())->withSession(['aktivitas_terakhir' => now()->timestamp]);
    }

    public function test_alur_lengkap_dari_pengajuan_sampai_unduh(): void
    {
        $p = $this->buat();
        $this->assertMatchesRegularExpression('/^TL(-[2-9A-Z]{4}){3}$/', $p->nomor_referensi);
        $this->assertSame('081234567890', $p->no_hp);
        $this->get('/ajukan/berhasil')->assertSee($p->nomor_referensi);

        $this->post('/cek-status', ['nik' => $p->nik, 'nomor_referensi' => strtolower($p->nomor_referensi)])->assertRedirect('/cek-status/hasil');
        $this->get('/cek-status/hasil')->assertSee('Menunggu')->assertDontSee($p->nik);
        $this->get('/cek-status/unduh')->assertNotFound();

        $this->sebagai('operator')->get("/petugas/permohonan/{$p->id_permohonan}")->assertOk()->assertSee($p->nik);
        $this->get("/petugas/permohonan/{$p->id_permohonan}/pratinjau")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->post("/petugas/permohonan/{$p->id_permohonan}/setujui")->assertSessionHas('sukses');
        $arsip = ArsipSurat::sole();
        $this->assertStringContainsString('470/001/DS-TL/', $arsip->nomor_surat);
        Storage::disk('local')->assertExists($arsip->file_surat);

        $this->post("/petugas/permohonan/{$p->id_permohonan}/setujui")->assertSessionHas('gagal');
        $this->post("/petugas/permohonan/{$p->id_permohonan}/tolak", ['alasan_penolakan' => 'Coba tolak'])->assertSessionHas('gagal');
        $this->assertSame(1, ArsipSurat::count());

        $this->assertStringStartsWith('%PDF', $this->get("/petugas/arsip/{$arsip->id_arsip}/cetak")->assertOk()->getContent());
        $this->assertNotNull($arsip->fresh()->tanggal_cetak);

        $this->post('/cek-status', ['nik' => $p->nik, 'nomor_referensi' => $p->nomor_referensi]);
        $this->assertStringStartsWith('%PDF', $this->get('/cek-status/unduh')->assertOk()->getContent());
        foreach (['Pengajuan surat', 'Setujui surat', 'Cetak surat', 'Unduh surat'] as $a) {
            $this->assertDatabaseHas('log_aktivitas', ['aktivitas' => $a, 'id_permohonan' => $p->id_permohonan]);
        }
    }

    public function test_semua_template_dan_nomor_urut(): void
    {
        $isi = ['usaha' => ['nama_usaha' => 'Warung', 'bidang_usaha' => 'Dagang', 'alamat_usaha' => 'Jl. A'], 'pengantar' => ['tujuan_surat' => 'Dinas'], 'domisili' => null];
        $this->sebagai('operator');
        foreach ($isi as $template => $tambahan) {
            $this->post('/ajukan', $this->data(['jenis_surat' => $template, 'data_tambahan' => $tambahan]))->assertSessionHasNoErrors();
            $p = PermohonanSurat::latest('id_permohonan')->first();
            $this->post("/petugas/permohonan/{$p->id_permohonan}/setujui")->assertSessionHas('sukses');
        }
        $this->assertEquals([1, 2, 3], ArsipSurat::orderBy('id_arsip')->pluck('urutan')->all());
    }

    public function test_penolakan_menampilkan_alasan(): void
    {
        $p = $this->buat();
        $this->sebagai('operator')->post("/petugas/permohonan/{$p->id_permohonan}/tolak", ['alasan_penolakan' => 'NIK tidak cocok'])->assertSessionHas('sukses');
        $this->post('/cek-status', ['nik' => $p->nik, 'nomor_referensi' => $p->nomor_referensi]);
        $this->get('/cek-status/hasil')->assertSee('NIK tidak cocok');
    }

    public function test_sr01_sr03_sr11_input_tidak_valid_ditolak(): void
    {
        foreach ([
            ['nik', '123'], ['nik', '00000000000000AB'], ['nik', ['a']], ['nama', 'Budi<script>'], ['nama', 'Budi123'], ['no_hp', '0812'],
            ['alamat', '<img src=x>'], ['agama', 'Lain'], ['jenis_surat', 'tidak-ada'], ['jenis_surat', ''], ['tanggal_lahir', now()->addDay()->format('Y-m-d')], ['keperluan', ''],
        ] as [$kolom, $nilai]) {
            $this->post('/ajukan', $this->data([$kolom => $nilai]))->assertSessionHasErrors($kolom);
            $this->app['cache']->flush();
        }
        $this->post('/ajukan', $this->data(['jenis_surat' => 'usaha']))->assertSessionHasErrors('data_tambahan.nama_usaha');
        $this->assertSame(0, PermohonanSurat::count());
    }

    public function test_status_tidak_bisa_diisi_lewat_form(): void
    {
        $this->post('/ajukan', $this->data(['status' => 'Selesai', 'nomor_referensi' => 'TL-AAAA-AAAA-AAAA']));
        $p = PermohonanSurat::sole();
        $this->assertSame('Menunggu', $p->status);
        $this->assertNotSame('TL-AAAA-AAAA-AAAA', $p->nomor_referensi);
    }

    public function test_sr02_sql_injection_dianggap_teks_biasa(): void
    {
        $this->buat();
        $this->sebagai('operator')->get('/petugas/permohonan?cari='.urlencode("' OR 1=1 -- "))->assertOk()->assertSee('Tidak ada yang cocok');
        $this->post('/cek-status', ['nik' => "' OR '1'='1", 'nomor_referensi' => "' OR 1=1"])->assertSessionHasErrors();
    }

    public function test_sr03_output_di_escape(): void
    {
        $p = $this->buat();
        DB::table('permohonan_surat')->update(['nama' => '<script>alert(1)</script>']);
        $this->sebagai('operator')->get("/petugas/permohonan/{$p->id_permohonan}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_sr04_sr05_hak_akses(): void
    {
        $p = $this->buat();
        foreach (['/petugas', '/petugas/permohonan', '/petugas/arsip', '/petugas/log', '/petugas/operator'] as $url) {
            $this->get($url)->assertRedirect('/masuk');
        }
        $this->sebagai('operator');
        foreach (['/petugas/log', '/petugas/operator', '/petugas/pengaturan', '/petugas/berita'] as $url) {
            $this->get($url)->assertForbidden();
        }
        foreach (['/petugas', '/petugas/permohonan', '/petugas/cetak', '/petugas/arsip', '/petugas/akun', "/petugas/permohonan/{$p->id_permohonan}/ubah"] as $url) {
            $this->get($url)->assertOk();
        }
        $this->sebagai('admin');
        foreach (['/petugas/permohonan', "/petugas/permohonan/{$p->id_permohonan}", '/petugas/cetak', '/petugas/arsip'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post("/petugas/permohonan/{$p->id_permohonan}/setujui")->assertForbidden();
        foreach (['/petugas', '/petugas/log', '/petugas/operator', '/petugas/operator/tambah', '/petugas/pengaturan'] as $url) {
            $this->get($url)->assertOk();
        }
        config(['surat.admin_bisa_verifikasi' => true]);
        $this->get('/petugas/permohonan')->assertOk();
    }

    public function test_sr06_password_bcrypt_dan_data_pribadi_terenkripsi(): void
    {
        $this->assertStringStartsWith('$2y$', DB::table('users')->value('password'));
        $p = $this->buat();
        $baris = DB::table('permohonan_surat')->first();
        foreach (['nik', 'alamat', 'no_hp'] as $kolom) {
            $this->assertStringNotContainsString($p->$kolom, $baris->$kolom);
        }
    }

    public function test_cek_status_butuh_nik_yang_cocok(): void
    {
        $p = $this->buat();
        $this->post('/cek-status', ['nik' => '0000000000000009', 'nomor_referensi' => $p->nomor_referensi])->assertSessionHasErrors('nomor_referensi');
        $this->get('/cek-status/hasil')->assertRedirect('/cek-status');
        $this->get('/cek-status/unduh')->assertRedirect('/cek-status');
    }

    public function test_akses_warga_kedaluwarsa(): void
    {
        $p = $this->buat();
        $this->post('/cek-status', ['nik' => $p->nik, 'nomor_referensi' => $p->nomor_referensi]);
        $this->travel(16)->minutes();
        $this->get('/cek-status/hasil')->assertRedirect('/cek-status');
    }

    public function test_sr08_log_tidak_bisa_diubah(): void
    {
        $this->buat();
        $log = LogAktivitas::first();
        $this->assertStringNotContainsString('0000000000000001', $log->keterangan);
        $this->expectException(\LogicException::class);
        $log->update(['aktivitas' => 'x']);
    }

    public function test_login_logout_dan_brute_force(): void
    {
        User::where('username', 'operator')->first()->update(['password' => 'Rahasia123']);
        $this->post('/masuk', ['username' => 'operator', 'password' => 'Rahasia123'])->assertRedirect('/petugas');
        $this->get('/petugas')->assertOk();
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['username' => 'operator', 'password' => 'salah']);
        }
        $this->post('/masuk', ['username' => 'operator', 'password' => 'Rahasia123'])->assertSessionHasErrors('username');
        $this->assertGuest();
        foreach (['Login', 'Logout', 'Login gagal'] as $a) {
            $this->assertDatabaseHas('log_aktivitas', ['aktivitas' => $a]);
        }
    }

    public function test_sr09_sesi_habis_dan_akun_nonaktif(): void
    {
        $this->sebagai('operator')->get('/petugas')->assertOk();
        $this->travel(16)->minutes();
        $this->get('/petugas')->assertRedirect('/masuk');
        $this->assertGuest();
        $this->travelBack();
        User::where('username', 'operator')->first()->update(['aktif' => false]);
        $this->sebagai('operator')->get('/petugas')->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_sr10_error_hanya_pesan_umum(): void
    {
        config(['app.debug' => false]);
        \Illuminate\Support\Facades\Schema::drop('jenis_surat');
        $this->get('/')->assertStatus(500)->assertSee('Terjadi kesalahan')->assertDontSee('SQLSTATE')->assertDontSee('vendor');
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_batas_percobaan_cek_status(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/cek-status', ['nik' => '0000000000000001', 'nomor_referensi' => 'TL-AAAA-AAAA-AAAA']);
        }
        $this->post('/cek-status', [])->assertTooManyRequests();
    }

    public function test_file_arsip_yang_diubah_tidak_dikirim(): void
    {
        $p = $this->buat();
        $this->sebagai('operator')->post("/petugas/permohonan/{$p->id_permohonan}/setujui");
        $arsip = ArsipSurat::sole();
        Storage::disk('local')->put($arsip->file_surat, 'diubah');
        $this->get("/petugas/arsip/{$arsip->id_arsip}/unduh")->assertStatus(500);
        $this->assertDatabaseHas('log_aktivitas', ['aktivitas' => 'File arsip rusak']);
    }

    public function test_koreksi_data_tercatat(): void
    {
        $p = $this->buat();
        $this->sebagai('operator')->put("/petugas/permohonan/{$p->id_permohonan}", $this->data(['pekerjaan' => 'Petani']))->assertSessionHas('sukses');
        $this->assertSame('Petani', $p->fresh()->pekerjaan);
        $this->assertStringContainsString('kolom: pekerjaan', LogAktivitas::where('aktivitas', 'Ubah data')->sole()->keterangan);
    }

    public function test_admin_mengelola_operator_dan_password(): void
    {
        $isi = ['nama' => 'Sari', 'username' => 'sari.desa', 'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123', 'role' => 'admin'];
        $this->sebagai('admin')->post('/petugas/operator', $isi)->assertSessionHas('sukses');
        $sari = User::where('username', 'sari.desa')->sole();
        $this->assertSame('operator', $sari->role);
        $this->put("/petugas/operator/{$sari->id_user}", ['nama' => 'Sari B', 'username' => 'sari.desa'])->assertSessionHas('sukses');
        $this->assertFalse($sari->fresh()->aktif);
        $admin = User::where('username', 'admin')->first();
        $this->put("/petugas/operator/{$admin->id_user}", $isi)->assertNotFound();

        $admin->update(['password' => 'Awal12345']);
        $this->flushSession();
        $this->actingAs($admin->fresh())->withSession(['aktivitas_terakhir' => now()->timestamp])
            ->put('/petugas/akun', ['password_lama' => 'Awal12345', 'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'])->assertSessionHas('sukses');
        $this->get('/petugas')->assertOk();
    }

    public function test_pengaturan_dan_logo(): void
    {
        $isi = ['nama_desa' => 'Teluk Lancar', 'kecamatan' => 'Bantan', 'kabupaten' => 'Bengkalis', 'provinsi' => 'Riau', 'format_nomor' => '{kode}/{urut}/{tahun}', 'kepala_desa' => 'Nama Contoh'];
        $this->sebagai('admin')->put('/petugas/pengaturan', [...$isi, 'logo' => UploadedFile::fake()->image('logo.png', 100, 120)])->assertSessionHasNoErrors();
        $this->get('/logo')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->put('/petugas/pengaturan', [...$isi, 'logo' => UploadedFile::fake()->create('jahat.php', 5)])->assertSessionHasErrors('logo');
        $this->put('/petugas/pengaturan', [...$isi, 'format_nomor' => '{kode}/{tahun}'])->assertSessionHasErrors('format_nomor');
        $j = JenisSurat::where('kode_template', 'usaha')->first();
        $this->put("/petugas/jenis-surat/{$j->id_jenis}", ['nama_jenis' => 'SKU', 'kode_nomor' => '503'])->assertSessionHas('sukses');
        $this->get('/ajukan')->assertOk()->assertDontSee('value="usaha"', false);
        $this->post('/ajukan', $this->data(['jenis_surat' => 'usaha']))->assertSessionHasErrors('jenis_surat');
        // Logo ikut masuk PDF.
        $p = $this->buat();
        $this->sebagai('operator')->post("/petugas/permohonan/{$p->id_permohonan}/setujui")->assertSessionHas('sukses');
    }

    public function test_header_keamanan_dan_halaman_publik(): void
    {
        foreach (['/', '/layanan', '/berita', '/profil', '/kontak', '/ajukan', '/ajukan?jenis=usaha', '/cek-status', '/masuk', '/lupa-password'] as $url) {
            $r = $this->get($url)->assertOk();
            foreach (['Content-Security-Policy', 'X-Frame-Options', 'X-Content-Type-Options', 'Referrer-Policy'] as $h) {
                $r->assertHeader($h);
            }
            // CSP melarang style dan script inline, jadi tidak boleh ada di halaman.
            $this->assertDoesNotMatchRegularExpression('/ style="| on\w+="|<style|<script(?! src)/', $r->getContent());
        }
    }

    public function test_halaman_cetak_surat(): void
    {
        $p = $this->buat();
        $this->sebagai('operator')->post("/petugas/permohonan/{$p->id_permohonan}/setujui");
        $this->get('/petugas/cetak')->assertOk()->assertSee($p->nomor_referensi);
        $this->get('/petugas/cetak?tampil=semua&cari='.$p->nomor_referensi)->assertSee($p->nomor_referensi);
        $this->get('/petugas/arsip/'.ArsipSurat::sole()->id_arsip.'/cetak')->assertOk();
        $this->get('/petugas/cetak')->assertDontSee($p->nomor_referensi);
        $this->get('/petugas/cetak?tampil=sudah')->assertSee($p->nomor_referensi);
    }

    public function test_berita_desa(): void
    {
        $isi = ['judul' => 'Gotong royong hari Minggu', 'kategori' => 'Kegiatan', 'isi' => 'Kumpul di balai desa.', 'terbit' => '1'];
        $this->post('/petugas/berita', $isi)->assertRedirect('/masuk');
        $this->sebagai('operator')->post('/petugas/berita', $isi)->assertForbidden();
        $this->sebagai('admin')->post('/petugas/berita', [...$isi, 'gambar' => UploadedFile::fake()->image('a.jpg', 200, 150)])->assertSessionHas('sukses');
        $b = Berita::sole();
        $gambar = $b->gambar;
        $this->get('/')->assertSee($b->judul);
        $this->get('/berita?kategori=Kegiatan')->assertSee($b->judul);
        $this->get('/berita?kategori=Pengumuman')->assertDontSee($b->judul);
        $this->get("/berita/{$b->slug}")->assertOk()->assertSee('Kumpul di balai desa.');
        $this->get("/berita/{$b->slug}/gambar")->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get("/petugas/berita/{$b->id_berita}/ubah")->assertOk();
        $this->post('/petugas/berita', [...$isi, 'isi' => 'Halo <script>alert(1)</script>'])->assertSessionHasErrors('isi');
        $this->post('/petugas/berita', [...$isi, 'gambar' => UploadedFile::fake()->create('jahat.php', 5)])->assertSessionHasErrors('gambar');

        // Judul sama tetap mendapat alamat berbeda.
        $this->post('/petugas/berita', $isi);
        $this->assertDatabaseHas('berita', ['slug' => $b->slug.'-2']);

        // Tidak dicentang tampil: hilang dari website. Gambar lama ikut terhapus.
        $this->put("/petugas/berita/{$b->id_berita}", ['judul' => $b->judul, 'kategori' => 'Berita', 'isi' => $b->isi, 'hapus_gambar' => '1'])->assertSessionHas('sukses');
        $this->get("/berita/{$b->slug}")->assertNotFound();
        Storage::disk('local')->assertMissing($gambar);
        $this->delete("/petugas/berita/{$b->id_berita}")->assertSessionHas('sukses');
        $this->assertSame(1, Berita::count());
    }

    public function test_reset_password_lewat_server(): void
    {
        $lama = User::where('username', 'admin')->value('password');
        $this->artisan('petugas:reset-password', ['username' => 'admin'])->assertSuccessful();
        $this->assertNotSame($lama, User::where('username', 'admin')->value('password'));
        $this->artisan('petugas:reset-password', ['username' => 'tidak.ada'])->assertFailed();
    }

    public function test_di_balik_ngrok_memakai_https_dan_ip_pengunjung(): void
    {
        $h = ['X-Forwarded-Proto' => 'https', 'X-Forwarded-For' => '203.0.113.7'];
        $this->withHeaders($h)->get('/masuk')->assertSee('https://', false)->assertDontSee('action="http://', false);
        $this->withHeaders($h)->post('/masuk', ['username' => 'tidak.ada', 'password' => 'salah']);
        $this->assertDatabaseHas('log_aktivitas', ['aktivitas' => 'Login gagal', 'ip_address' => '203.0.113.7']);

        // Header dari luar yang bukan lewat proxy lokal diabaikan.
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.9'])->withHeaders($h)->post('/masuk', ['username' => 'tidak.ada', 'password' => 'salah']);
        $this->assertDatabaseHas('log_aktivitas', ['ip_address' => '198.51.100.9']);
    }
}
