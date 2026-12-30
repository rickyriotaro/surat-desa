@extends('layout.publik')
@section('judul', 'Status surat')
@section('isi')
<div class="wadah bagian sempit">
    <p class="kembali"><a href="{{ route('status') }}">@include('komponen.ikon', ['n' => 'chevron-left'])Cek nomor lain</a></p>
    <div class="judul-baris"><h1>{{ $p->jenis->nama_jenis }}</h1>@include('komponen.status', ['status' => $p->status])</div>
    <ol class="langkah">
        <li class="sudah"><strong>Permohonan masuk</strong><small>{{ $p->tanggal_pengajuan->translatedFormat('d F Y, H.i') }}</small></li>
        @if ($p->menunggu())
            <li class="kini"><strong>Menunggu diperiksa petugas</strong><small>Cek lagi nanti dengan nomor yang sama</small></li>
            <li><strong>Surat siap diunduh</strong></li>
        @elseif ($p->status === 'Ditolak')
            <li class="batal"><strong>Permohonan ditolak</strong><small>{{ $p->tanggal_verifikasi->translatedFormat('d F Y, H.i') }}</small></li>
        @else
            <li class="sudah"><strong>Disetujui petugas</strong><small>{{ $p->tanggal_verifikasi->translatedFormat('d F Y, H.i') }}</small></li>
            <li class="sudah"><strong>Surat siap diunduh</strong><small>Nomor {{ $p->arsip->nomor_surat }}</small></li>
        @endif
    </ol>
    @if ($p->status === 'Ditolak')
        <div class="pesan gagal">@include('komponen.ikon', ['n' => 'circle-alert'])<span><strong>Alasan:</strong> {{ $p->alasan_penolakan }}</span></div>
        <a class="tombol utama besar" href="{{ route('ajukan', ['jenis' => $p->jenis->kode_template]) }}">Ajukan lagi</a>
    @elseif ($p->arsip)
        <a class="tombol utama besar" href="{{ route('status.unduh') }}">@include('komponen.ikon', ['n' => 'download'])Unduh surat (PDF)</a>
    @endif
    <dl class="rincian kotak atas-jarak">
        <div><dt>Nomor referensi</dt><dd>{{ $p->nomor_referensi }}</dd></div>
        <div><dt>Nama</dt><dd>{{ $p->nama }}</dd></div>
        <div><dt>NIK</dt><dd>{{ $p->nikSamar() }}</dd></div>
    </dl>
</div>
@endsection
