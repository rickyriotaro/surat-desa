@extends('layout.publik')
@section('judul', $berita->judul)
@section('isi')
<article class="wadah bagian sempit">
    <p class="kembali"><a href="{{ route('berita') }}">@include('komponen.ikon', ['n' => 'chevron-left'])Berita desa</a></p>
    <p class="berita-info"><b class="kategori {{ strtolower($berita->kategori) }}">{{ $berita->kategori }}</b> <time datetime="{{ $berita->tanggal_terbit->format('Y-m-d') }}">{{ $berita->tanggal_terbit->translatedFormat('d F Y') }}</time></p>
    <h1>{{ $berita->judul }}</h1>
    @if ($berita->gambar)<img class="gambar-utama" src="{{ route('berita.gambar', $berita) }}" alt="">@endif
    <div class="prosa">{!! nl2br(e($berita->isi)) !!}</div>
</article>
@if ($lainnya->isNotEmpty())
<section class="pucat"><div class="wadah bagian"><h2>Berita lainnya</h2><div class="berita-daftar banyak">@foreach ($lainnya as $b)@include('komponen.kartu-berita')@endforeach</div></div></section>
@endif
@endsection
