@extends('layout.petugas')
@section('judul', 'Log aktivitas')
@section('isi')
<form class="saring" method="get">
    <label class="cari">Cari <input type="search" name="cari" value="{{ $saring['cari'] ?? '' }}" placeholder="Username, keterangan, atau IP" maxlength="100"></label>
    <label>Aktivitas <select name="aktivitas"><option value="">Semua</option>@foreach (App\Models\LogAktivitas::AKTIVITAS as $a)<option @selected(($saring['aktivitas'] ?? '') === $a)>{{ $a }}</option>@endforeach</select></label>
    <label>Dari <input type="date" name="dari" value="{{ $saring['dari'] ?? '' }}"></label>
    <label>Sampai <input type="date" name="sampai" value="{{ $saring['sampai'] ?? '' }}"></label>
    <button class="tombol utama">Tampilkan</button>
    @if (array_filter($saring))<a class="tombol polos" href="{{ route('petugas.log') }}">Hapus filter</a>@endif
</form>
<section class="panel"><table>
    <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th><th>Keterangan</th><th>Alamat IP dan perangkat</th></tr></thead>
    <tbody>
    @forelse ($daftar as $l)
        <tr><td data-label="Waktu" class="rapat">{{ $l->waktu_log->format('d/m/Y H.i.s') }}</td><td data-label="Pelaku">{{ $l->user?->username ?? 'Pengunjung' }}</td><td data-label="Aktivitas"><strong>{{ $l->aktivitas }}</strong></td><td data-label="Keterangan" class="luas">{{ $l->keterangan }}</td><td data-label="IP dan perangkat"><span class="perangkat" title="{{ $l->perangkat }}">{{ $l->ip_address }}<small>{{ $l->perangkat }}</small></span></td></tr>
    @empty
        <tr><td colspan="5" class="kosong">Tidak ada catatan yang cocok.</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
