{{-- SR-10: hanya pesan umum. Tidak memakai database supaya tetap tampil saat database mati. --}}
<!doctype html>
<html lang="id">
<head>
    <title>{{ $judul }}</title>
    @include('komponen.kepala-html')
</head>
<body class="publik">
<main class="wadah galat-halaman">
    <img src="{{ asset('img/ikon.svg') }}" alt="" width="56" height="56">
    <h1>{{ $judul }}</h1>
    <p>{{ $teks }}</p>
    <a class="tombol utama" href="{{ url('/') }}">Ke beranda</a>
</main>
</body>
</html>
