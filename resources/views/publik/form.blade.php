@extends('layout.publik')
@section('judul', 'Ajukan surat')
@section('isi')
<div class="kepala-halaman"><div class="wadah sempit"><h1>Formulir pengajuan surat</h1><p>Siapkan KTP. Datamu hanya dipakai petugas desa untuk membuat surat.</p></div></div>
<div class="wadah bagian sempit">
    @if ($errors->any())<div class="pesan gagal" role="alert">@include('komponen.ikon', ['n' => 'circle-alert'])<span>Ada isian yang perlu diperbaiki. Lihat tulisan merah di bawah.</span></div>@endif
    @if ($daftarJenis->isEmpty())
        <p>Belum ada surat yang bisa diajukan online. Silakan datang ke kantor desa.</p>
    @else
    <form method="post" action="{{ route('ajukan.simpan') }}" class="formulir" data-sekali>
        @csrf
        <fieldset>
            <legend>1. Jenis surat</legend>
            @include('komponen.isian', ['nama' => 'jenis_surat', 'label' => 'Surat yang diajukan', 'kosong' => 'Pilih jenis surat', 'nilai' => $dipilih?->kode_template, 'pilihan' => $daftarJenis->pluck('nama_jenis', 'kode_template')->all(), 'atribut' => ['data-pilih-jenis' => 1]])
        </fieldset>
        <fieldset>
            <legend>2. Data diri</legend>
            @include('komponen.data-diri')
        </fieldset>
        <fieldset>
            <legend>3. Isi surat</legend>
            @foreach ($daftarJenis as $j)
                @if ($j->isianTambahan())
                <fieldset class="kisi tambahan" data-untuk="{{ $j->kode_template }}" @if($dipilih?->isNot($j) ?? true) hidden disabled @endif>
                    <legend class="sr">Isian {{ $j->nama_jenis }}</legend>
                    @foreach ($j->isianTambahan() as $kolom => $label)@include('komponen.isian', ['nama' => "data_tambahan[$kolom]", 'label' => $label, 'nilai' => null, 'jenis' => 'text', 'petunjuk' => null, 'lebar' => $kolom === 'alamat_usaha' || $kolom === 'tujuan_surat', 'atribut' => ['maxlength' => 150]])@endforeach
                </fieldset>
                @endif
            @endforeach
            @include('komponen.keperluan')
        </fieldset>
        <div class="kirim"><p>Periksa lagi NIK dan nama sebelum mengirim. Data yang sudah terkirim hanya bisa diperbaiki petugas.</p><button class="tombol utama besar">Kirim permohonan</button></div>
    </form>
    @endif
</div>
@endsection
