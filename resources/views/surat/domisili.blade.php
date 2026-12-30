@extends('surat.kerangka')
@section('isi')
<p class="menjorok">Yang bertanda tangan di bawah ini, Kepala Desa {{ $desa['nama_desa'] }}, Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, menerangkan bahwa:</p>
@include('surat.identitas')
<p class="menjorok">Orang tersebut di atas benar berdomisili di Desa {{ $desa['nama_desa'] }}, Kecamatan {{ $desa['kecamatan'] }}, Kabupaten {{ $desa['kabupaten'] }}, pada alamat yang tercantum.</p>
<p class="menjorok">Surat keterangan ini dibuat untuk keperluan: <strong>{{ $p->keperluan }}</strong>.</p>
<p class="menjorok">Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>
@endsection
