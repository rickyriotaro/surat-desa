<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Admin menulis berita, pengumuman, dan kegiatan desa. */
class BeritaController extends Controller
{
    public function index()
    {
        return view('petugas.berita', ['daftar' => Berita::orderByDesc('tanggal_terbit')->orderByDesc('id_berita')->paginate(15)]);
    }

    public function tambah()
    {
        return view('petugas.berita-form', ['berita' => new Berita(['terbit' => true, 'kategori' => 'Berita'])]);
    }

    public function simpan(Request $request)
    {
        $berita = new Berita($this->validasi($request));
        $berita->terbit = $request->boolean('terbit');
        $berita->slug = Berita::buatSlug($berita->judul);
        $berita->id_user = $request->user()->id_user;
        $berita->tanggal_terbit = now();
        $this->pasangGambar($request, $berita);
        $berita->save();
        LogAktivitas::catat('Kelola berita', "Menambah: {$berita->judul}");

        return redirect()->route('petugas.berita')->with('sukses', $berita->terbit ? 'Tulisan sudah tampil di website.' : 'Tulisan disimpan, tapi belum ditampilkan.');
    }

    public function ubah(Berita $berita)
    {
        return view('petugas.berita-form', ['berita' => $berita]);
    }

    public function perbarui(Request $request, Berita $berita)
    {
        $berita->fill($this->validasi($request));
        $berita->terbit = $request->boolean('terbit');
        $lama = $this->pasangGambar($request, $berita);
        $berita->save();
        if ($lama) {
            Storage::disk('local')->delete($lama);
        }
        LogAktivitas::catat('Kelola berita', "Mengubah: {$berita->judul}");

        return redirect()->route('petugas.berita')->with('sukses', 'Perubahan disimpan.');
    }

    public function hapus(Berita $berita)
    {
        $berita->delete();
        if ($berita->gambar) {
            Storage::disk('local')->delete($berita->gambar);
        }
        LogAktivitas::catat('Kelola berita', "Menghapus: {$berita->judul}");

        return redirect()->route('petugas.berita')->with('sukses', 'Tulisan dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'min:5', 'max:150', 'regex:/^[^<>]*$/u'],
            'kategori' => ['required', 'string', Rule::in(Berita::KATEGORI)],
            'isi' => ['required', 'string', 'min:10', 'max:10000', 'regex:/^[^<>]*$/u'],
            'gambar' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'dimensions:max_width=5000,max_height=5000', 'max:2048'],
        ], ['gambar.dimensions' => 'Ukuran gambar maksimal 5000 x 5000 piksel.']);
        unset($data['gambar']);

        return $data;
    }

    /** Mengembalikan gambar lama yang harus dihapus, kalau ada. */
    private function pasangGambar(Request $request, Berita $berita): ?string
    {
        if (! $request->hasFile('gambar') && ! $request->boolean('hapus_gambar')) {
            return null;
        }
        $lama = $berita->gambar;
        $berita->gambar = $request->hasFile('gambar') ? $request->file('gambar')->store('berita', 'local') : null;

        return $lama;
    }
}
