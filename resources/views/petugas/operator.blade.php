@extends('layout.petugas')
@section('judul', 'Operator')
@section('aksi')<a class="tombol utama" href="{{ route('petugas.operator.tambah') }}">@include('komponen.ikon', ['n' => 'plus'])Tambah operator</a>@endsection
@section('isi')
<section class="panel"><table>
    <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Akun</th><th><span class="sr">Tindakan</span></th></tr></thead>
    <tbody>
    @forelse ($daftar as $o)
        <tr><td data-label="Nama"><strong>{{ $o->nama }}</strong></td><td data-label="Username">{{ $o->username }}</td><td data-label="Email">{{ $o->email ?: 'Belum diisi' }}</td><td data-label="Akun"><span class="status {{ $o->aktif ? 'selesai' : 'ditolak' }}">{{ $o->aktif ? 'Aktif' : 'Nonaktif' }}</span></td><td class="aksi"><a class="tombol mini" href="{{ route('petugas.operator.ubah', $o) }}">Ubah</a></td></tr>
    @empty
        <tr><td colspan="5" class="kosong">Belum ada operator. Tambahkan satu supaya ada yang memeriksa permohonan.</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
