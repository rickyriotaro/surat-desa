@foreach ([['beranda', 'Beranda', 'beranda'], ['layanan', 'Layanan', 'layanan'], ['berita', 'Berita', 'berita*'], ['profil', 'Profil desa', 'profil'], ['kontak', 'Kontak', 'kontak']] as [$rute, $label, $pola])
    <a href="{{ route($rute) }}" @if(request()->routeIs($pola)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<a class="menu-cek" href="{{ route('status') }}" @if(request()->routeIs('status*')) aria-current="page" @endif>Cek status</a>
<a class="tombol kuning" href="{{ route('ajukan') }}">Ajukan surat</a>
