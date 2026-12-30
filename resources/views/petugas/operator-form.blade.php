@extends('layout.petugas')
@section('judul', $operator->exists ? 'Ubah operator' : 'Tambah operator')
@section('isi')
<form method="post" action="{{ $operator->exists ? route('petugas.operator.perbarui', $operator) : route('petugas.operator.simpan') }}" class="panel isi-padat batas">
    @csrf @if($operator->exists) @method('put') @endif
    <div class="kisi">
        @include('komponen.isian', ['nama' => 'nama', 'label' => 'Nama', 'nilai' => $operator->nama, 'atribut' => ['maxlength' => 100]])
        @include('komponen.isian', ['nama' => 'username', 'label' => 'Username', 'nilai' => $operator->username, 'petunjuk' => 'Huruf kecil, angka, titik, atau garis bawah', 'atribut' => ['maxlength' => 50, 'autocomplete' => 'off', 'autocapitalize' => 'none']])
        @include('komponen.isian', ['nama' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $operator->email, 'wajib' => false, 'lebar' => true, 'atribut' => ['maxlength' => 150]])
        @include('komponen.isian', ['nama' => 'password', 'label' => $operator->exists ? 'Password baru' : 'Password', 'jenis' => 'password', 'wajib' => ! $operator->exists, 'petunjuk' => $operator->exists ? 'Kosongkan kalau tidak diganti' : 'Minimal 8 karakter, ada huruf dan angka', 'atribut' => ['autocomplete' => 'new-password', 'maxlength' => 72]])
        @include('komponen.isian', ['nama' => 'password_confirmation', 'label' => 'Ulangi password', 'jenis' => 'password', 'wajib' => ! $operator->exists, 'petunjuk' => null, 'atribut' => ['autocomplete' => 'new-password', 'maxlength' => 72]])
    </div>
    @if ($operator->exists)<label class="centang"><input type="checkbox" name="aktif" value="1" @checked($errors->any() ? old('aktif') : $operator->aktif)> Akun aktif dan boleh masuk</label>@endif
    <div class="baris"><button class="tombol utama">Simpan</button><a class="tombol" href="{{ route('petugas.operator') }}">Batal</a></div>
</form>
@endsection
