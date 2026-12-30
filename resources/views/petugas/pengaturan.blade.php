@extends('layout.petugas')
@section('judul', 'Pengaturan')
@section('isi')
<form method="post" action="{{ route('petugas.pengaturan.simpan') }}" enctype="multipart/form-data" class="panel isi-padat">
    @csrf @method('put')
    <h2>Data desa dan kop surat</h2>
    <div class="kisi">
        @include('komponen.isian', ['nama' => 'nama_desa', 'label' => 'Nama desa', 'nilai' => $isi['nama_desa']])
        @include('komponen.isian', ['nama' => 'kecamatan', 'label' => 'Kecamatan', 'nilai' => $isi['kecamatan']])
        @include('komponen.isian', ['nama' => 'kabupaten', 'label' => 'Kabupaten', 'nilai' => $isi['kabupaten']])
        @include('komponen.isian', ['nama' => 'provinsi', 'label' => 'Provinsi', 'nilai' => $isi['provinsi']])
        @include('komponen.isian', ['nama' => 'alamat_kantor', 'label' => 'Alamat kantor', 'nilai' => $isi['alamat_kantor'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'kode_pos', 'label' => 'Kode pos', 'nilai' => $isi['kode_pos'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'telepon', 'label' => 'Telepon', 'nilai' => $isi['telepon'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $isi['email'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'jam_layanan', 'label' => 'Jam layanan', 'nilai' => $isi['jam_layanan'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'kepala_desa', 'label' => 'Nama kepala desa', 'nilai' => $isi['kepala_desa'], 'wajib' => false])
        @include('komponen.isian', ['nama' => 'format_nomor', 'label' => 'Format nomor surat', 'nilai' => $isi['format_nomor'], 'petunjuk' => 'Harus ada {urut} dan {tahun}. Boleh pakai {kode} dan {bulan}'])
        @include('komponen.isian', ['nama' => 'logo', 'label' => 'Logo desa', 'jenis' => 'file', 'wajib' => false, 'petunjuk' => ($isi['logo'] ? 'Logo sudah ada, pilih file untuk mengganti. ' : '').'PNG atau JPG, maksimal 1 MB', 'atribut' => ['accept' => 'image/png,image/jpeg']])
        @include('komponen.isian', ['nama' => 'profil', 'label' => 'Profil desa', 'jenis' => 'textarea', 'baris' => 6, 'nilai' => $isi['profil'], 'wajib' => false, 'lebar' => true, 'petunjuk' => 'Tampil di halaman Profil desa'])
    </div>
    <button class="tombol utama">Simpan data desa</button>
</form>
<section class="panel isi-padat">
    <h2>Jenis surat</h2>
    @foreach ($daftarJenis as $j)
        @php $kantong = $errors->getBag('jenis'.$j->id_jenis); @endphp
        <form method="post" action="{{ route('petugas.jenis.simpan', $j) }}" class="saring jenis">
            @csrf @method('put')
            <label class="tumbuh">Nama surat <input name="nama_jenis" value="{{ $kantong->any() ? old('nama_jenis') : $j->nama_jenis }}" required maxlength="100"></label>
            <label>Kode <input name="kode_nomor" value="{{ $kantong->any() ? old('kode_nomor') : $j->kode_nomor }}" required maxlength="20" size="8"></label>
            <label class="centang"><input type="checkbox" name="aktif" value="1" @checked($j->aktif)> Bisa diajukan</label>
            <button class="tombol">Simpan</button>
            @if ($kantong->any())<p class="galat">{{ $kantong->first() }}</p>@endif
        </form>
    @endforeach
</section>
@endsection
