<!doctype html>
<html lang="id">
<head>
    <title>@yield('judul') | Petugas Desa {{ $desa['nama_desa'] }}</title>
    @include('komponen.kepala-html')
</head>
<body class="petugas" data-timeout="{{ config('surat.timeout_menit') * 60 }}">
<a class="lewati" href="#isi">Langsung ke isi</a>
<aside class="sisi">
    @include('komponen.merek', ['ke' => route('petugas.dasbor')])
    <div class="tenun" aria-hidden="true"></div>
    @include('layout.menu-petugas')
</aside>
<header class="atas-hp">
    @include('komponen.merek', ['ke' => route('petugas.dasbor')])
    <details class="menu-hp">
        <summary><span class="buka">@include('komponen.ikon', ['n' => 'menu'])</span><span class="tutup">@include('komponen.ikon', ['n' => 'x'])</span>Menu</summary>
        <div class="laci">@include('layout.menu-petugas')</div>
    </details>
</header>
<main id="isi" class="kerja">
    @hasSection('kembali')<p class="kembali">@yield('kembali')</p>@endif
    <div class="kerja-kepala"><h1>@yield('judul')</h1>@yield('aksi')</div>
    @include('komponen.pesan')
    @yield('isi')
</main>
<dialog class="tanya" aria-labelledby="tanya-teks">
    <p id="tanya-teks"></p>
    <div class="baris"><button class="tombol utama" type="button" data-ya>Ya, lanjutkan</button><button class="tombol" type="button" data-tidak>Batal</button></div>
</dialog>
</body>
</html>
