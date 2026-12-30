<!doctype html>
<html lang="id">
<head>
    <title>@yield('judul') | Desa {{ $desa['nama_desa'] }}</title>
    @include('komponen.kepala-html')
</head>
<body class="publik">
<a class="lewati" href="#isi">Langsung ke isi</a>
<header class="kepala">
    <div class="wadah kepala-isi">
        @include('komponen.merek', ['ke' => route('beranda')])
        <nav class="menu-lebar" aria-label="Menu utama">@include('layout.menu-publik')</nav>
        <details class="menu-hp">
            <summary><span class="buka">@include('komponen.ikon', ['n' => 'menu'])</span><span class="tutup">@include('komponen.ikon', ['n' => 'x'])</span>Menu</summary>
            <nav aria-label="Menu utama">@include('layout.menu-publik')</nav>
        </details>
    </div>
</header>
<main id="isi">@yield('isi')</main>
<footer class="kaki">
    <div class="tenun" aria-hidden="true"></div>
    <div class="wadah kaki-isi">
        <div>
            <strong>Kantor Desa {{ $desa['nama_desa'] }}</strong>
            <p>@if ($desa['alamat_kantor']){{ $desa['alamat_kantor'] }}<br>@endif Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}<br>{{ $desa['provinsi'] }} {{ $desa['kode_pos'] }}</p>
        </div>
        <nav aria-label="Layanan surat">
            <strong>Layanan surat</strong>
            <a href="{{ route('ajukan') }}">Ajukan surat</a>
            <a href="{{ route('status') }}">Cek status surat</a>
            <a href="{{ route('layanan') }}">Jenis surat</a>
        </nav>
        <nav aria-label="Tentang desa">
            <strong>Tentang desa</strong>
            <a href="{{ route('berita') }}">Berita desa</a>
            <a href="{{ route('profil') }}">Profil desa</a>
            <a href="{{ route('kontak') }}">Kontak</a>
            <a href="{{ route('masuk') }}">Masuk petugas</a>
        </nav>
    </div>
</footer>
</body>
</html>
