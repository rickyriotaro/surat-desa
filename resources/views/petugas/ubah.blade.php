@extends('layout.petugas')
@section('judul', 'Koreksi data pemohon')
@section('kembali')<a href="{{ route('petugas.permohonan.lihat', $p) }}">@include('komponen.ikon', ['n' => 'chevron-left'])Detail pengajuan</a>@endsection
@section('isi')
<p>Perubahan ini tercatat di log aktivitas.</p>
<form method="post" action="{{ route('petugas.permohonan.simpan', $p) }}" class="panel isi-padat batas" data-sekali>
    @csrf @method('put')
    <fieldset><legend>Data diri</legend>@include('komponen.data-diri')</fieldset>
    <fieldset>
        <legend>Isi surat</legend>
        <div class="kisi">
            @foreach ($jenis->isianTambahan() as $kolom => $label)@include('komponen.isian', ['nama' => "data_tambahan[$kolom]", 'label' => $label, 'nilai' => $p->data_tambahan[$kolom] ?? null, 'jenis' => 'text', 'atribut' => ['maxlength' => 150]])@endforeach
            @include('komponen.keperluan')
        </div>
    </fieldset>
    <div class="baris"><button class="tombol utama">Simpan</button><a class="tombol" href="{{ route('petugas.permohonan.lihat', $p) }}">Batal</a></div>
</form>
@endsection
