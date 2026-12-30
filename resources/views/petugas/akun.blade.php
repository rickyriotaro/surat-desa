@extends('layout.petugas')
@section('judul', 'Ganti password')
@section('isi')
<form method="post" action="{{ route('petugas.akun.simpan') }}" class="panel isi-padat tumpuk batas-kecil">
    @csrf @method('put')
    @include('komponen.isian', ['nama' => 'password_lama', 'label' => 'Password lama', 'jenis' => 'password', 'atribut' => ['autocomplete' => 'current-password', 'maxlength' => 72]])
    @include('komponen.isian', ['nama' => 'password', 'label' => 'Password baru', 'jenis' => 'password', 'petunjuk' => 'Minimal 8 karakter, ada huruf dan angka', 'atribut' => ['autocomplete' => 'new-password', 'maxlength' => 72]])
    @include('komponen.isian', ['nama' => 'password_confirmation', 'label' => 'Ulangi password baru', 'jenis' => 'password', 'petunjuk' => null, 'atribut' => ['autocomplete' => 'new-password', 'maxlength' => 72]])
    <button class="tombol utama">Ganti password</button>
</form>
@endsection
