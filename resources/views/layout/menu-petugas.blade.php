@php
    $menu = [['petugas.dasbor', 'Dashboard', 'petugas.dasbor', 'layout-dashboard']];
    if (Gate::allows('kelola-surat')) {
        $menu[] = ['petugas.permohonan', 'Data pengajuan', 'petugas.permohonan*', 'inbox'];
        $menu[] = ['petugas.cetak', 'Cetak surat', 'petugas.cetak', 'printer'];
        $menu[] = ['petugas.arsip', 'Arsip surat', 'petugas.arsip', 'archive'];
    }
    if (Gate::allows('kelola-sistem')) {
        $menu[] = ['petugas.berita', 'Berita desa', 'petugas.berita*', 'newspaper'];
        $menu[] = ['petugas.operator', 'Operator', 'petugas.operator*', 'users'];
        $menu[] = ['petugas.log', 'Log aktivitas', 'petugas.log', 'history'];
        $menu[] = ['petugas.pengaturan', 'Pengaturan', 'petugas.pengaturan', 'settings'];
    }
@endphp
<nav aria-label="Menu petugas">
    @foreach ($menu as [$rute, $label, $pola, $ikon])
        <a href="{{ route($rute) }}" @if(request()->routeIs($pola)) aria-current="page" @endif>
            @include('komponen.ikon', ['n' => $ikon])<span>{{ $label }}</span>
            @if ($rute === 'petugas.permohonan' && $jumlahMenunggu)<b class="lencana">{{ $jumlahMenunggu }}<span class="sr"> menunggu diperiksa</span></b>@endif
        </a>
    @endforeach
    <a href="{{ route('beranda') }}" target="_blank" rel="noopener">@include('komponen.ikon', ['n' => 'external-link'])<span>Lihat website</span></a>
</nav>
<div class="sisi-akun">
    <p><strong>{{ auth()->user()->nama }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></p>
    <a href="{{ route('petugas.akun') }}" @if(request()->routeIs('petugas.akun')) aria-current="page" @endif>@include('komponen.ikon', ['n' => 'key-round'])<span>Ganti password</span></a>
    <form method="post" action="{{ route('keluar') }}">@csrf<button>@include('komponen.ikon', ['n' => 'log-out'])<span>Keluar</span></button></form>
</div>
