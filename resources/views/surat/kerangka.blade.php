{{-- Kerangka PDF: kop, judul, isi, tanda tangan. Sesuaikan dengan contoh surat asli desa. --}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $p->jenis->nama_jenis }}</title>
<style>
    @page { margin: 1.8cm 2.3cm 2cm 2.5cm; }
    body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.45; color: #000; }
    p { margin: 0 0 10pt; text-align: justify; }
    .kop { width: 100%; border-bottom: 3pt double #000; padding-bottom: 6pt; margin-bottom: 16pt; }
    .kop td { vertical-align: middle; text-align: center; line-height: 1.2; }
    .kop .logo { width: 70pt; }
    .kop .logo img { width: 60pt; }
    .kop .satu { font-size: 14pt; font-weight: bold; }
    .kop .dua { font-size: 17pt; font-weight: bold; }
    .kop .tiga { font-size: 10pt; }
    .judul { text-align: center; margin-bottom: 16pt; }
    .judul strong { font-size: 14pt; text-decoration: underline; }
    .data { margin: 0 0 10pt 20pt; }
    .data td { vertical-align: top; padding: 1pt 0; }
    .data .l { width: 130pt; }
    .data .t { width: 12pt; }
    .menjorok { text-indent: 30pt; }
    .ttd { width: 100%; margin-top: 18pt; page-break-inside: avoid; }
    .ttd .kanan { width: 50%; text-align: center; }
    .ruang { height: 65pt; }
    .contoh { position: fixed; top: 42%; left: 0; right: 0; text-align: center; font-size: 60pt; color: #dddddd; z-index: -1; }
</style>
</head>
<body>
@if ($pratinjau)<div class="contoh">PRATINJAU</div>@endif
<table class="kop"><tr>
    @if ($logo)<td class="logo"><img src="{{ $logo }}" alt=""></td>@endif
    <td>
        <div class="satu">PEMERINTAH KABUPATEN {{ mb_strtoupper($desa['kabupaten']) }}</div>
        <div class="satu">KECAMATAN {{ mb_strtoupper($desa['kecamatan']) }}</div>
        <div class="dua">DESA {{ mb_strtoupper($desa['nama_desa']) }}</div>
        <div class="tiga">{{ implode(' | ', array_filter([$desa['alamat_kantor'], $desa['kode_pos'] ? 'Kode pos '.$desa['kode_pos'] : '', $desa['telepon'] ? 'Telp. '.$desa['telepon'] : '', $desa['email']])) }}</div>
    </td>
    @if ($logo)<td class="logo"></td>@endif
</tr></table>
<div class="judul"><strong>{{ mb_strtoupper($p->jenis->nama_jenis) }}</strong><br>Nomor: {{ $nomor }}</div>
@yield('isi')
<table class="ttd"><tr><td></td><td class="kanan">
    {{ $desa['nama_desa'] }}, {{ $tanggal }}<br>Kepala Desa {{ $desa['nama_desa'] }}
    <div class="ruang"></div>
    <strong>{{ $desa['kepala_desa'] ?: '(........................................)' }}</strong>
</td></tr></table>
</body>
</html>
