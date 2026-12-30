@extends('layout.petugas')
@section('judul', $berita->exists ? 'Ubah berita' : 'Tulis berita')
@section('kembali')<a href="{{ route('petugas.berita') }}">@include('komponen.ikon', ['n' => 'chevron-left'])Berita desa</a>@endsection
@section('isi')
<form method="post" enctype="multipart/form-data" action="{{ $berita->exists ? route('petugas.berita.perbarui', $berita->id_berita) : route('petugas.berita.simpan') }}" class="panel isi-padat batas" data-sekali>
    @csrf @if($berita->exists) @method('put') @endif
    <div class="kisi">
        @include('komponen.isian', ['nama' => 'judul', 'label' => 'Judul', 'nilai' => $berita->judul, 'lebar' => true, 'atribut' => ['maxlength' => 150, 'minlength' => 5]])
        @include('komponen.isian', ['nama' => 'kategori', 'label' => 'Kategori', 'nilai' => $berita->kategori, 'pilihan' => App\Models\Berita::KATEGORI])
        @include('komponen.isian', ['nama' => 'gambar', 'label' => 'Gambar', 'jenis' => 'file', 'wajib' => false, 'petunjuk' => 'PNG atau JPG, maksimal 2 MB', 'atribut' => ['accept' => 'image/png,image/jpeg']])
        @include('komponen.isian', ['nama' => 'isi', 'label' => 'Isi', 'jenis' => 'textarea', 'baris' => 12, 'nilai' => $berita->isi, 'lebar' => true, 'petunjuk' => 'Tekan Enter dua kali untuk paragraf baru', 'atribut' => ['maxlength' => 10000]])
    </div>
    @if ($berita->gambar)<div class="gambar-kini"><img src="{{ route('berita.gambar', $berita) }}" alt="Gambar saat ini"><label class="centang"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar ini</label></div>@endif
    <label class="centang"><input type="checkbox" name="terbit" value="1" @checked($errors->any() ? old('terbit') : $berita->terbit)> Tampilkan di website</label>
    <div class="baris"><button class="tombol utama">Simpan</button><a class="tombol" href="{{ route('petugas.berita') }}">Batal</a></div>
</form>
@if ($berita->exists)
<form method="post" action="{{ route('petugas.berita.hapus', $berita->id_berita) }}" data-tanya="Hapus tulisan ini? Tulisan yang dihapus tidak bisa dikembalikan.">@csrf @method('delete')<button class="tombol polos merah">@include('komponen.ikon', ['n' => 'trash-2'])Hapus tulisan</button></form>
@endif
@endsection
