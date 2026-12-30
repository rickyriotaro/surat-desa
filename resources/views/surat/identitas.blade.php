<table class="data">
    <tr><td class="l">Nama</td><td class="t">:</td><td><strong>{{ $p->nama }}</strong></td></tr>
    <tr><td class="l">NIK</td><td class="t">:</td><td>{{ $p->nik }}</td></tr>
    <tr><td class="l">Tempat, tanggal lahir</td><td class="t">:</td><td>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->translatedFormat('d F Y') }}</td></tr>
    <tr><td class="l">Jenis kelamin</td><td class="t">:</td><td>{{ $p->jenis_kelamin }}</td></tr>
    <tr><td class="l">Agama</td><td class="t">:</td><td>{{ $p->agama }}</td></tr>
    <tr><td class="l">Pekerjaan</td><td class="t">:</td><td>{{ $p->pekerjaan }}</td></tr>
    <tr><td class="l">Alamat</td><td class="t">:</td><td>{{ $p->alamat }}</td></tr>
</table>
