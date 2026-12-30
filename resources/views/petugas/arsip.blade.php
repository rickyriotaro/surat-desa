@extends('layout.petugas')
@section('judul', 'Arsip surat')
@section('isi')
<form class="saring" method="get">
    <label class="cari">Cari <input type="search" name="cari" value="{{ $saring['cari'] ?? '' }}" placeholder="Nama atau nomor surat" maxlength="100"></label>
    <label>Jenis surat <select name="jenis"><option value="">Semua</option>@foreach ($daftarJenis as $j)<option value="{{ $j->id_jenis }}" @selected(($saring['jenis'] ?? '') == $j->id_jenis)>{{ $j->nama_jenis }}</option>@endforeach</select></label>
    <label>Tahun <select name="tahun"><option value="">Semua</option>@foreach ($daftarTahun as $t)<option @selected(($saring['tahun'] ?? '') == $t)>{{ $t }}</option>@endforeach</select></label>
    <button class="tombol utama">Tampilkan</button>
    @if (array_filter($saring))<a class="tombol polos" href="{{ route('petugas.arsip') }}">Hapus filter</a>@endif
</form>
<section class="panel"><table>
    <thead><tr><th>Nomor surat</th><th>Nama pemohon</th><th>Jenis surat</th><th>Tanggal arsip</th><th><span class="sr">Tindakan</span></th></tr></thead>
    <tbody>
    @forelse ($daftar as $a)
        <tr>
            <td data-label="Nomor surat" class="rapat"><strong>{{ $a->nomor_surat }}</strong></td><td data-label="Nama pemohon"><a href="{{ route('petugas.permohonan.lihat', $a->permohonan) }}">{{ $a->permohonan->nama }}</a></td><td data-label="Jenis surat">{{ $a->permohonan->jenis->nama_jenis }}</td>
            <td data-label="Tanggal arsip">{{ $a->tanggal_terbit->format('d/m/Y') }}</td>
            <td class="aksi"><a class="tombol mini" href="{{ route('petugas.arsip.cetak', $a) }}" target="_blank" rel="noopener">@include('komponen.ikon', ['n' => 'printer'])Cetak</a> <a class="tombol mini" href="{{ route('petugas.arsip.unduh', $a) }}">@include('komponen.ikon', ['n' => 'download'])Unduh</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="kosong">{{ array_filter($saring) ? 'Tidak ada yang cocok dengan pencarian ini.' : 'Arsip terisi otomatis setelah ada surat yang disetujui.' }}</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
