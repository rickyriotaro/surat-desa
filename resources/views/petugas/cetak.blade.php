@extends('layout.petugas')
@section('judul', 'Cetak surat')
@section('isi')
<nav class="tab" aria-label="Status cetak">
    @foreach (['belum' => 'Belum dicetak', 'sudah' => 'Sudah dicetak', 'semua' => 'Semua'] as $k => $label)<a href="{{ route('petugas.cetak', array_filter(['tampil' => $k, 'cari' => $cari])) }}" @if($tampil === $k) aria-current="page" @endif>{{ $label }}@if($k === 'belum' && $jumlahBelum) ({{ $jumlahBelum }})@endif</a>@endforeach
</nav>
<form class="saring" method="get">
    <input type="hidden" name="tampil" value="{{ $tampil }}">
    <label class="cari">Cari <input type="search" name="cari" value="{{ $cari }}" placeholder="Nomor referensi, nomor surat, atau nama" maxlength="100"></label>
    <button class="tombol utama">Cari</button>
</form>
<section class="panel"><table>
    <thead><tr><th>Nama pemohon</th><th>Jenis surat</th><th>Nomor referensi</th><th>Terbit</th><th>Terakhir dicetak</th><th><span class="sr">Tindakan</span></th></tr></thead>
    <tbody>
    @forelse ($daftar as $a)
        <tr>
            <td data-label="Nama pemohon"><strong>{{ $a->permohonan->nama }}</strong><small class="bawah">{{ $a->nomor_surat }}</small></td><td data-label="Jenis surat">{{ $a->permohonan->jenis->nama_jenis }}</td>
            <td data-label="Nomor referensi" class="rapat">{{ $a->permohonan->nomor_referensi }}</td><td data-label="Terbit">{{ $a->tanggal_terbit->format('d/m/Y') }}</td><td data-label="Terakhir dicetak">{{ $a->tanggal_cetak?->format('d/m/Y H.i') ?? 'Belum' }}</td>
            <td class="aksi"><a class="tombol mini utama" href="{{ route('petugas.arsip.cetak', $a) }}" target="_blank" rel="noopener">@include('komponen.ikon', ['n' => 'printer'])Cetak</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">{{ $cari ? 'Tidak ada yang cocok dengan pencarian ini.' : ($tampil === 'belum' ? 'Semua surat yang terbit sudah dicetak.' : 'Belum ada surat di sini.') }}</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
