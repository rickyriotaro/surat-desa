@extends('layout.publik')
@section('judul', 'Cek status surat')
@section('isi')
<div class="kepala-halaman"><div class="wadah kecil"><h1>Cek status surat</h1><p>Masukkan nomor referensi dan NIK yang dipakai saat mengajukan.</p></div></div>
<div class="wadah bagian kecil">
    @include('komponen.form-status')
    <p class="catatan">Nomor referensi hilang? Datang ke kantor desa dan bawa KTP.</p>
</div>
@endsection
