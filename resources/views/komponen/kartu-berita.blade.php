<a class="berita" href="{{ route('berita.baca', $b) }}">
    @if ($b->gambar)<img src="{{ route('berita.gambar', $b) }}" alt="" loading="lazy">@endif
    <span class="berita-isi">
        <span class="berita-info"><b class="kategori {{ strtolower($b->kategori) }}">{{ $b->kategori }}</b> <time datetime="{{ $b->tanggal_terbit->format('Y-m-d') }}">{{ $b->tanggal_terbit->translatedFormat('d F Y') }}</time></span>
        <strong>{{ $b->judul }}</strong>
        <span class="ket">{{ $b->ringkasan() }}</span>
    </span>
</a>
