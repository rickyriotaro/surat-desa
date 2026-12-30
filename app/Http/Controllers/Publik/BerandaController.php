<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\JenisSurat;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Storage;

class BerandaController extends Controller
{
    public function index()
    {
        return view('publik.beranda', [
            'daftarJenis' => JenisSurat::where('aktif', true)->orderBy('nama_jenis')->get(),
            'daftarBerita' => Berita::tampil()->limit(4)->get(),
        ]);
    }

    public function layanan()
    {
        return view('publik.layanan', ['daftarJenis' => JenisSurat::where('aktif', true)->orderBy('nama_jenis')->get()]);
    }

    public function profil()
    {
        return view('publik.profil');
    }

    public function kontak()
    {
        return view('publik.kontak');
    }

    public function logo()
    {
        $logo = Pengaturan::semua()['logo'];
        abort_if($logo === '' || ! Storage::disk('local')->exists($logo), 404);

        return Storage::disk('local')->response($logo, null, ['Cache-Control' => 'public, max-age=3600']);
    }
}
