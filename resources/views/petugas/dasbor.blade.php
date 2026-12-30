@extends('layout.petugas')
@section('judul', 'Dashboard')
@section('isi')
@can('kelola-sistem')
    @if ($desa['kepala_desa'] === '' || $desa['alamat_kantor'] === '')
        <div class="pesan info">@include('komponen.ikon', ['n' => 'info'])<span>Nama kepala desa atau alamat kantor belum diisi, jadi kop dan tanda tangan surat belum lengkap. <a href="{{ route('petugas.pengaturan') }}">Lengkapi di Pengaturan</a></span></div>
    @endif
@endcan
<dl class="angka">
    <div><dt>@include('komponen.ikon', ['n' => 'inbox'])Surat masuk</dt><dd>{{ $jumlah->sum() }}</dd></div>
    <div class="menunggu"><dt>@include('komponen.ikon', ['n' => 'clock'])Menunggu diperiksa</dt><dd>{{ $jumlah['Menunggu'] ?? 0 }}</dd></div>
    <div class="selesai"><dt>@include('komponen.ikon', ['n' => 'circle-check'])Selesai</dt><dd>{{ $jumlah['Selesai'] ?? 0 }}</dd></div>
    <div class="ditolak"><dt>@include('komponen.ikon', ['n' => 'circle-x'])Ditolak</dt><dd>{{ $jumlah['Ditolak'] ?? 0 }}</dd></div>
</dl>
@if ($antrean !== null)
<section class="panel">
    <div class="panel-kepala"><h2>Perlu diperiksa</h2><a href="{{ route('petugas.permohonan') }}">Semua pengajuan</a></div>
    <table>
        <thead><tr><th>Nama</th><th>Jenis surat</th><th>Diajukan</th><th><span class="sr">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse ($antrean as $p)
            <tr><td data-label="Nama"><strong>{{ $p->nama }}</strong></td><td data-label="Jenis surat">{{ $p->jenis->nama_jenis }}</td><td data-label="Diajukan">{{ $p->tanggal_pengajuan->diffForHumans() }}</td><td class="aksi"><a class="tombol mini utama" href="{{ route('petugas.permohonan.lihat', $p) }}">Periksa</a></td></tr>
        @empty
            <tr><td colspan="4" class="kosong">Semua permohonan sudah diperiksa.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endif
<div class="dua">
    @if ($logTerbaru !== null)
    <section class="panel">
        <div class="panel-kepala"><h2>Aktivitas terbaru</h2><a href="{{ route('petugas.log') }}">Semua log</a></div>
        <table>
            <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th></tr></thead>
            <tbody>
            @forelse ($logTerbaru as $l)
                <tr><td data-label="Waktu">{{ $l->waktu_log->format('d/m/Y H.i') }}</td><td data-label="Pelaku">{{ $l->user?->username ?? 'Pengunjung' }}</td><td data-label="Aktivitas">{{ $l->aktivitas }}</td></tr>
            @empty
                <tr><td colspan="3" class="kosong">Belum ada aktivitas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
    @endif
    <section class="panel">
        <div class="panel-kepala"><h2>Pengajuan per jenis surat</h2></div>
        <ul class="batang">
            @php $terbanyak = max(1, $perJenis->max('total')); @endphp
            @foreach ($perJenis as $j)<li><span>{{ $j['nama'] }}</span><b>{{ $j['total'] }}</b><progress max="{{ $terbanyak }}" value="{{ $j['total'] }}" aria-hidden="true"></progress></li>@endforeach
        </ul>
        <p class="panel-kaki">{{ $terbitBulanIni }} surat terbit bulan ini @can('kelola-sistem')dan {{ $operatorAktif }} operator aktif @endcan</p>
    </section>
</div>
@endsection
