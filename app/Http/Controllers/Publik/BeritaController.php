<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->validate(['kategori' => ['nullable', 'string', Rule::in(Berita::KATEGORI)]])['kategori'] ?? null;

        return view('publik.berita', [
            'daftar' => Berita::tampil()->when($kategori, fn ($q) => $q->where('kategori', $kategori))->paginate(9)->withQueryString(),
            'kategori' => $kategori,
        ]);
    }

    public function baca(Berita $berita)
    {
        abort_unless($berita->terbit, 404);

        return view('publik.baca', [
            'berita' => $berita,
            'lainnya' => Berita::tampil()->whereKeyNot($berita->id_berita)->limit(3)->get(),
        ]);
    }

    public function gambar(Berita $berita)
    {
        // Gambar berita yang belum terbit hanya bisa dilihat petugas.
        abort_unless($berita->terbit || auth()->check(), 404);
        abort_unless($berita->gambar && Storage::disk('local')->exists($berita->gambar), 404);

        return Storage::disk('local')->response($berita->gambar, null, ['Cache-Control' => 'public, max-age=3600']);
    }
}
