@extends('layout.publik')
@section('judul', 'Lupa password')
@section('isi')
<div class="wadah bagian kecil">
    <div class="kotak masuk">
        <h1>Lupa password</h1>
        <p><strong>Operator:</strong> minta admin desa membuat password baru lewat menu Operator.</p>
        <p><strong>Admin:</strong> hubungi pengelola website untuk mereset password.</p>
        <p class="pengantar">Password tidak bisa direset sendiri dari halaman ini supaya akun petugas tidak mudah diambil alih.</p>
        <a class="tombol utama penuh" href="{{ route('masuk') }}">Kembali ke halaman masuk</a>
    </div>
</div>
@endsection
