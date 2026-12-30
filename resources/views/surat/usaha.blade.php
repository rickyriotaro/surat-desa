@extends('surat.kerangka')
@section('isi')
<p class="menjorok">Yang bertanda tangan di bawah ini, Kepala Desa {{ $desa['nama_desa'] }}, Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, menerangkan bahwa:</p>
@include('surat.identitas')
<p>Orang tersebut di atas benar memiliki usaha dengan keterangan sebagai berikut:</p>
<table class="data">
    <tr><td class="l">Nama usaha</td><td class="t">:</td><td><strong>{{ $p->data_tambahan['nama_usaha'] ?? '' }}</strong></td></tr>
    <tr><td class="l">Bidang usaha</td><td class="t">:</td><td>{{ $p->data_tambahan['bidang_usaha'] ?? '' }}</td></tr>
    <tr><td class="l">Alamat usaha</td><td class="t">:</td><td>{{ $p->data_tambahan['alamat_usaha'] ?? '' }}</td></tr>
</table>
<p class="menjorok">Surat keterangan ini dibuat untuk keperluan: <strong>{{ $p->keperluan }}</strong>.</p>
<p class="menjorok">Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>
@endsection
