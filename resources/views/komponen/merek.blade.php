<a class="merek" href="{{ $ke }}">
    @if ($desa['logo'])<img src="{{ route('logo') }}" alt="" width="40" height="46">@else<img src="{{ asset('img/ikon.svg') }}" alt="" width="38" height="38">@endif
    <span>Desa {{ $desa['nama_desa'] }}<small>Kecamatan {{ $desa['kecamatan'] }}, {{ $desa['kabupaten'] }}</small></span>
</a>
