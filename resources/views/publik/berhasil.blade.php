@extends('layout.publik')
@section('judul', 'Permohonan terkirim')
@section('isi')
<div class="wadah bagian sempit">
    <div class="tiket">
        <div class="tiket-atas">@include('komponen.ikon', ['n' => 'circle-check'])<div><h1>Pengajuan berhasil</h1><p>Petugas akan memeriksa datamu.</p></div></div>
        <div class="tiket-isi">
            <p>Nomor referensi</p>
            <strong id="nomor">{{ $nomor }}</strong>
            <button class="tombol" type="button" data-salin="nomor" hidden>@include('komponen.ikon', ['n' => 'copy'])<span>Salin nomor</span></button>
        </div>
    </div>
    <div class="pesan info">@include('komponen.ikon', ['n' => 'info'])<span><strong>Simpan nomor ini.</strong> Foto layar atau catat, karena status surat tidak bisa dicek tanpa nomor referensi.</span></div>
    <p>Setelah disetujui, surat bisa diunduh di halaman cek status dengan NIK dan nomor di atas.</p>
    <div class="baris"><a class="tombol utama" href="{{ route('status') }}">Cek status surat</a><a class="tombol" href="{{ route('beranda') }}">Ke beranda</a></div>
</div>
@endsection
