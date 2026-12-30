@extends('layout.petugas')
@section('judul', 'Berita desa')
@section('aksi')<a class="tombol utama" href="{{ route('petugas.berita.tambah') }}">@include('komponen.ikon', ['n' => 'plus'])Tulis berita</a>@endsection
@section('isi')
<section class="panel"><table>
    <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Tampil di website</th><th><span class="sr">Tindakan</span></th></tr></thead>
    <tbody>
    @forelse ($daftar as $b)
        <tr><td data-label="Judul"><strong>{{ $b->judul }}</strong></td><td data-label="Kategori"><b class="kategori {{ strtolower($b->kategori) }}">{{ $b->kategori }}</b></td><td data-label="Tanggal">{{ $b->tanggal_terbit->format('d/m/Y') }}</td><td data-label="Tampil di website">{{ $b->terbit ? 'Ya' : 'Tidak' }}</td>
            <td class="aksi"><a class="tombol mini" href="{{ route('petugas.berita.ubah', $b) }}">Ubah</a></td></tr>
    @empty
        <tr><td colspan="5" class="kosong">Belum ada tulisan. Tulis pengumuman pertama supaya tampil di beranda.</td></tr>
    @endforelse
    </tbody>
</table></section>
{{ $daftar->links('komponen.paginasi') }}
@endsection
