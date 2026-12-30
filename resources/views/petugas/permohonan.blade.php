@extends('layout.petugas')
@section('judul', 'Data pengajuan')
@section('isi')
<form class="saring" method="get">
    <label class="cari">Cari <input type="search" name="cari" value="{{ $saring['cari'] ?? '' }}" placeholder="Nama atau nomor referensi" maxlength="100"></label>
    <label>Status <select name="status"><option value="">Semua</option>@foreach (App\Models\PermohonanSurat::SEMUA_STATUS as $s)<option @selected(($saring['status'] ?? '') === $s)>{{ $s }}</option>@endforeach</select></label>
    <label>Jenis surat <select name="jenis"><option value="">Semua</option>@foreach ($daftarJenis as $j)<option value="{{ $j->id_jenis }}" @selected(($saring['jenis'] ?? '') == $j->id_jenis)>{{ $j->nama_jenis }}</option>@endforeach</select></label>
    <button class="tombol utama">Tampilkan</button>
    @if (array_filter($saring))<a class="tombol polos" href="{{ route('petugas.permohonan') }}">Hapus filter</a>@endif
</form>
<section class="panel"><table>
    <thead><tr><th>Nama</th><th>Jenis surat</th><th>Nomor referensi</th><th>Diajukan</th><th>Status</th><th><span class="sr">Tindakan</span></th></tr></thead>
    <tbody>
    @forelse ($daftar as $p)
        <tr>
            <td data-label="Nama"><strong>{{ $p->nama }}</strong></td><td data-label="Jenis surat">{{ $p->jenis->nama_jenis }}</td><td data-label="Nomor referensi" class="rapat">{{ $p->nomor_referensi }}</td>
            <td data-label="Diajukan">{{ $p->tanggal_pengajuan->format('d/m/Y H.i') }}</td><td data-label="Status">@include('komponen.status', ['status' => $p->status])</td>
            <td class="aksi"><a class="tombol mini {{ $p->menunggu() ? 'utama' : '' }}" href="{{ route('petugas.permohonan.lihat', $p) }}">{{ $p->menunggu() ? 'Periksa' : 'Lihat' }}</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="kosong">{{ array_filter($saring) ? 'Tidak ada yang cocok dengan pencarian ini.' : 'Belum ada pengajuan masuk.' }}</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
