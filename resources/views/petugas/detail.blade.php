@extends('layout.petugas')
@section('judul', $p->jenis->nama_jenis)
@section('kembali')<a href="{{ route('petugas.permohonan') }}">@include('komponen.ikon', ['n' => 'chevron-left'])Data pengajuan</a>@endsection
@section('aksi')@include('komponen.status', ['status' => $p->status])@endsection
@section('isi')
<div class="dua">
    <section class="panel">
        <div class="panel-kepala"><h2>Data pemohon</h2>@if ($p->menunggu())<a href="{{ route('petugas.permohonan.ubah', $p) }}">Koreksi data</a>@endif</div>
        <dl class="rincian">
            <div><dt>Nama</dt><dd>{{ $p->nama }}</dd></div>
            <div><dt>NIK</dt><dd class="angka-rata">{{ $p->nik }}</dd></div>
            <div><dt>Tempat, tanggal lahir</dt><dd>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->translatedFormat('d F Y') }}</dd></div>
            <div><dt>Jenis kelamin</dt><dd>{{ $p->jenis_kelamin }}</dd></div>
            <div><dt>Agama</dt><dd>{{ $p->agama }}</dd></div>
            <div><dt>Pekerjaan</dt><dd>{{ $p->pekerjaan }}</dd></div>
            <div><dt>Alamat</dt><dd>{{ $p->alamat }}</dd></div>
            <div><dt>Nomor HP</dt><dd><a href="tel:{{ $p->no_hp }}">{{ $p->no_hp }}</a></dd></div>
            @foreach ($p->jenis->isianTambahan() as $kolom => $label)<div><dt>{{ $label }}</dt><dd>{{ $p->data_tambahan[$kolom] ?? '' }}</dd></div>@endforeach
            <div><dt>Keperluan</dt><dd>{{ $p->keperluan }}</dd></div>
            <div><dt>Nomor referensi</dt><dd class="angka-rata">{{ $p->nomor_referensi }}</dd></div>
            <div><dt>Diajukan</dt><dd>{{ $p->tanggal_pengajuan->translatedFormat('d F Y, H.i') }}</dd></div>
        </dl>
    </section>
    <div>
        <section class="panel isi-padat">
            @if ($p->menunggu())
                <h2>Verifikasi</h2>
                <p>Cocokkan NIK dan nama dengan data kependudukan desa sebelum menyetujui.</p>
                <a class="tombol penuh" href="{{ route('petugas.permohonan.pratinjau', $p) }}" target="_blank" rel="noopener">@include('komponen.ikon', ['n' => 'eye'])Lihat pratinjau surat</a>
                <form method="post" action="{{ route('petugas.permohonan.setujui', $p) }}" data-sekali data-tanya="Setujui dan terbitkan surat untuk {{ $p->nama }}? Setelah terbit, datanya tidak bisa diubah.">
                    @csrf<button class="tombol utama penuh">@include('komponen.ikon', ['n' => 'check'])Setujui dan terbitkan</button>
                </form>
                <details class="tolak" @if($errors->has('alasan_penolakan')) open @endif>
                    <summary>Tolak permohonan</summary>
                    <form method="post" action="{{ route('petugas.permohonan.tolak', $p) }}" data-sekali>
                        @csrf
                        @include('komponen.isian', ['nama' => 'alasan_penolakan', 'label' => 'Alasan penolakan', 'jenis' => 'textarea', 'petunjuk' => 'Alasan ini dibaca warga di halaman cek status', 'atribut' => ['maxlength' => 500, 'minlength' => 5]])
                        <button class="tombol bahaya penuh">Tolak permohonan</button>
                    </form>
                </details>
            @elseif ($p->arsip)
                <h2>Surat sudah terbit</h2>
                <p>Nomor {{ $p->arsip->nomor_surat }}<br>Disetujui {{ $p->verifikator->nama }}, {{ $p->tanggal_verifikasi->translatedFormat('d F Y, H.i') }}</p>
                <a class="tombol utama penuh" href="{{ route('petugas.arsip.cetak', $p->arsip) }}" target="_blank" rel="noopener">@include('komponen.ikon', ['n' => 'printer'])Cetak surat</a>
                <a class="tombol penuh" href="{{ route('petugas.arsip.unduh', $p->arsip) }}">@include('komponen.ikon', ['n' => 'download'])Unduh PDF</a>
            @else
                <h2>Permohonan ditolak</h2>
                <p>{{ $p->alasan_penolakan }}</p>
                <p class="pengantar">Oleh {{ $p->verifikator?->nama }}, {{ $p->tanggal_verifikasi?->translatedFormat('d F Y, H.i') }}</p>
            @endif
        </section>
        <section class="panel isi-padat">
            <h2>Riwayat</h2>
            <ul class="riwayat">
                @forelse ($riwayat as $l)<li><strong>{{ $l->aktivitas }}</strong><small>{{ $l->user?->nama ?? 'Warga' }}, {{ $l->waktu_log->format('d/m/Y H.i') }}</small></li>@empty<li>Belum ada riwayat.</li>@endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
