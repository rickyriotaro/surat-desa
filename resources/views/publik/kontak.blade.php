@extends('layout.publik')
@section('judul', 'Kontak')
@section('isi')
<div class="kepala-halaman"><div class="wadah"><h1>Kontak</h1><p>Hubungi atau datang ke Kantor Desa {{ $desa['nama_desa'] }}.</p></div></div>
<div class="wadah bagian sempit-kiri">
    <ul class="kontak">
        <li>@include('komponen.ikon', ['n' => 'map-pin'])<div><strong>Alamat</strong><p>@if ($desa['alamat_kantor']){{ $desa['alamat_kantor'] }}, @endif Desa {{ $desa['nama_desa'] }}, Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, {{ $desa['provinsi'] }} {{ $desa['kode_pos'] }}</p>
            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode('Kantor Desa '.$desa['nama_desa'].', '.$desa['kecamatan'].', '.$desa['kabupaten']) }}" target="_blank" rel="noopener noreferrer">Buka di Google Maps</a></div></li>
        @if ($desa['telepon'])<li>@include('komponen.ikon', ['n' => 'phone'])<div><strong>Telepon</strong><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $desa['telepon']) }}">{{ $desa['telepon'] }}</a></p></div></li>@endif
        @if ($desa['email'])<li>@include('komponen.ikon', ['n' => 'mail'])<div><strong>Email</strong><p><a href="mailto:{{ $desa['email'] }}">{{ $desa['email'] }}</a></p></div></li>@endif
        @if ($desa['jam_layanan'])<li>@include('komponen.ikon', ['n' => 'clock'])<div><strong>Jam layanan</strong><p>{{ $desa['jam_layanan'] }}</p></div></li>@endif
    </ul>
</div>
@endsection
