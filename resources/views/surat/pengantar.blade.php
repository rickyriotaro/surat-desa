@extends('surat.kerangka')
@section('isi')
<p class="menjorok">Yang bertanda tangan di bawah ini, Kepala Desa {{ $desa['nama_desa'] }}, Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, memberikan pengantar kepada:</p>
@include('surat.identitas')
<table class="data">
    <tr><td class="l">Ditujukan kepada</td><td class="t">:</td><td>{{ $p->data_tambahan['tujuan_surat'] ?? '' }}</td></tr>
    <tr><td class="l">Keperluan</td><td class="t">:</td><td><strong>{{ $p->keperluan }}</strong></td></tr>
</table>
<p class="menjorok">Orang tersebut di atas adalah warga Desa {{ $desa['nama_desa'] }}. Kami mohon kiranya yang bersangkutan dapat dibantu sesuai keperluannya.</p>
<p class="menjorok">Demikian surat pengantar ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>
@endsection
