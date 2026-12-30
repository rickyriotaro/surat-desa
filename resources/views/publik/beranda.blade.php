@extends('layout.publik')
@section('judul', 'Beranda')
@section('isi')
<section class="sambut">
    <div class="wadah sambut-isi">
        <div class="sambut-teks">
            <h1>Selamat datang di Desa {{ $desa['nama_desa'] }}</h1>
            <p>Urus surat desa dari rumah lewat HP. Isi formulir, simpan nomor referensinya, lalu unduh surat setelah disetujui petugas. Tidak perlu membuat akun.</p>
            <div class="baris"><a class="tombol kuning besar" href="{{ route('ajukan') }}">Ajukan surat</a><a class="tombol garis besar" href="{{ route('layanan') }}">Lihat layanan</a></div>
        </div>
        <div class="kartu-cek">
            <h2>Sudah mengajukan?</h2>
            @include('komponen.form-status')
        </div>
    </div>
    <div class="tenun" aria-hidden="true"></div>
</section>
<section class="wadah bagian">
    <h2>Surat yang bisa diajukan</h2>
    @include('komponen.daftar-jenis')
</section>
<section class="wadah bagian kabar">
    <div>
        <div class="judul-baris"><h2>Berita desa</h2>@if ($daftarBerita->isNotEmpty())<a href="{{ route('berita') }}">Semua berita</a>@endif</div>
        <div class="berita-daftar">
            @forelse ($daftarBerita as $b)@include('komponen.kartu-berita')@empty<p class="kosong">Belum ada berita. Pengumuman dan kegiatan desa akan tampil di sini.</p>@endforelse
        </div>
    </div>
    <nav class="menu-cepat" aria-label="Menu cepat">
        <h2>Menu cepat</h2>
        <a href="{{ route('layanan') }}">@include('komponen.ikon', ['n' => 'file-text'])Layanan surat</a>
        <a href="{{ route('status') }}">@include('komponen.ikon', ['n' => 'search'])Cek status surat</a>
        <a href="{{ route('profil') }}">@include('komponen.ikon', ['n' => 'landmark'])Profil desa</a>
        <a href="{{ route('kontak') }}">@include('komponen.ikon', ['n' => 'phone'])Kontak</a>
    </nav>
</section>
<section class="pucat"><div class="wadah bagian">
    <h2>Cara mengajukan</h2>
    @include('komponen.cara')
</div></section>
@endsection
