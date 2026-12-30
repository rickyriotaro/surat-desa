@extends('layout.publik')
@section('judul', 'Berita desa')
@section('isi')
<div class="kepala-halaman"><div class="wadah"><h1>Berita desa</h1><p>Berita, pengumuman, dan kegiatan di Desa {{ $desa['nama_desa'] }}.</p></div></div>
<div class="wadah bagian">
    <nav class="tab" aria-label="Kategori berita">
        <a href="{{ route('berita') }}" @if(! $kategori) aria-current="page" @endif>Semua</a>
        @foreach (App\Models\Berita::KATEGORI as $k)<a href="{{ route('berita', ['kategori' => $k]) }}" @if($kategori === $k) aria-current="page" @endif>{{ $k }}</a>@endforeach
    </nav>
    <div class="berita-daftar banyak">
        @forelse ($daftar as $b)@include('komponen.kartu-berita')@empty<p class="kosong">Belum ada {{ strtolower($kategori ?? 'berita') }} yang ditampilkan.</p>@endforelse
    </div>
    {{ $daftar->links('komponen.paginasi') }}
</div>
@endsection
