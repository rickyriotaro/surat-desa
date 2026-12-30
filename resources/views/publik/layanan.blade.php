@extends('layout.publik')
@section('judul', 'Layanan surat')
@section('isi')
<div class="kepala-halaman"><div class="wadah"><h1>Layanan surat</h1><p>Pilih surat yang kamu butuhkan, lalu isi formulirnya.</p></div></div>
<div class="wadah bagian">@include('komponen.daftar-jenis')</div>
<section class="pucat"><div class="wadah bagian">
    <h2>Cara mengajukan</h2>
    @include('komponen.cara')
    <div class="baris atas-jarak"><a class="tombol utama" href="{{ route('ajukan') }}">Ajukan surat</a><a class="tombol" href="{{ route('status') }}">Cek status surat</a></div>
</div></section>
@endsection
