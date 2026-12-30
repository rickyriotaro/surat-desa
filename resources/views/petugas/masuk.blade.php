@extends('layout.publik')
@section('judul', 'Masuk petugas')
@section('isi')
<div class="wadah bagian kecil">
    <div class="kotak masuk">
        <h1>Masuk petugas</h1>
        <p class="pengantar">Khusus admin dan operator desa.</p>
        @include('komponen.pesan')
        <form method="post" action="{{ route('masuk.proses') }}" class="tumpuk">
            @csrf
            @include('komponen.isian', ['nama' => 'username', 'label' => 'Username', 'atribut' => ['maxlength' => 50, 'autocomplete' => 'username', 'autocapitalize' => 'none']])
            @include('komponen.isian', ['nama' => 'password', 'label' => 'Password', 'jenis' => 'password', 'atribut' => ['maxlength' => 72, 'autocomplete' => 'current-password']])
            <button class="tombol utama penuh">Masuk</button>
        </form>
        <p class="baris-ujung"><a href="{{ route('lupa') }}">Lupa password?</a><a href="{{ route('beranda') }}">Kembali ke beranda</a></p>
    </div>
</div>
@endsection
