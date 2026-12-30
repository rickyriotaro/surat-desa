@extends('layout.publik')
@section('judul', 'Profil desa')
@section('isi')
<div class="kepala-halaman"><div class="wadah"><h1>Profil Desa {{ $desa['nama_desa'] }}</h1><p>Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, {{ $desa['provinsi'] }}</p></div></div>
<div class="wadah bagian baca">
    <div class="prosa">@if ($desa['profil']){!! nl2br(e($desa['profil'])) !!}@else Profil desa belum diisi.@endif</div>
    <dl class="rincian kotak">
        @if ($desa['kepala_desa'])<div><dt>Kepala desa</dt><dd>{{ $desa['kepala_desa'] }}</dd></div>@endif
        <div><dt>Kecamatan</dt><dd>{{ $desa['kecamatan'] }}</dd></div>
        <div><dt>Kabupaten</dt><dd>{{ $desa['kabupaten'] }}</dd></div>
        <div><dt>Provinsi</dt><dd>{{ $desa['provinsi'] }}</dd></div>
        @if ($desa['kode_pos'])<div><dt>Kode pos</dt><dd>{{ $desa['kode_pos'] }}</dd></div>@endif
    </dl>
</div>
@endsection
