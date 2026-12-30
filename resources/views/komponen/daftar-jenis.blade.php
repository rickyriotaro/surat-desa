<ul class="layanan">
    @forelse ($daftarJenis as $j)
        <li><a href="{{ route('ajukan', ['jenis' => $j->kode_template]) }}">
            <span class="ikon-kotak">@include('komponen.ikon', ['n' => ['domisili' => 'house', 'usaha' => 'store', 'pengantar' => 'send'][$j->kode_template] ?? 'file-text'])</span>
            <strong>{{ $j->nama_jenis }}</strong>
            <span class="ket">{{ $j->deskripsi }}</span>
            <span class="ajak">Ajukan surat ini</span>
        </a></li>
    @empty
        <li class="kosong">Belum ada surat yang bisa diajukan online. Silakan datang ke kantor desa.</li>
    @endforelse
</ul>
