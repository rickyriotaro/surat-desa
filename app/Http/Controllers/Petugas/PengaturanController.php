<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function form()
    {
        return view('petugas.pengaturan', ['isi' => Pengaturan::semua(), 'daftarJenis' => JenisSurat::orderBy('nama_jenis')->get()]);
    }

    public function simpan(Request $request)
    {
        $teks = ['string', 'max:150', 'regex:/^[^<>]*$/u'];
        $data = $request->validate([
            'nama_desa' => ['required', ...$teks],
            'kecamatan' => ['required', ...$teks],
            'kabupaten' => ['required', ...$teks],
            'provinsi' => ['required', ...$teks],
            'alamat_kantor' => ['nullable', ...$teks],
            'kode_pos' => ['nullable', 'digits:5'],
            'telepon' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]+$/'],
            'email' => ['nullable', 'string', 'email', 'max:150'],
            'jam_layanan' => ['nullable', ...$teks],
            'kepala_desa' => ['nullable', ...$teks],
            'format_nomor' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9\/.{}\-]+$/', function (string $a, mixed $v, Closure $gagal) {
                // Tanpa {urut} dan {tahun}, nomor surat bisa kembar.
                if (! str_contains((string) $v, '{urut}') || ! str_contains((string) $v, '{tahun}')) {
                    $gagal('Format nomor harus memuat {urut} dan {tahun}.');
                }
            }],
            'profil' => ['nullable', 'string', 'max:5000', 'regex:/^[^<>]*$/u'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'dimensions:max_width=2000,max_height=2000', 'max:1024'],
        ]);

        unset($data['logo']);
        if ($request->hasFile('logo')) {
            // Nama file dibuat acak oleh Laravel, nama asli dari pengguna tidak dipakai.
            $lama = Pengaturan::semua()['logo'];
            $data['logo'] = $request->file('logo')->store('logo', 'local');
            if ($lama !== '') {
                Storage::disk('local')->delete($lama);
            }
        }
        Pengaturan::simpanSemua($data);
        LogAktivitas::catat('Ubah pengaturan', 'Data desa');

        return back()->with('sukses', 'Data desa disimpan.');
    }

    public function simpanJenis(Request $request, JenisSurat $jenis)
    {
        $data = $request->validateWithBag('jenis'.$jenis->id_jenis, [
            'nama_jenis' => ['required', 'string', 'max:100', 'regex:/^[^<>]*$/u'],
            'kode_nomor' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9.\-]+$/'],
        ]);
        $jenis->update([...$data, 'aktif' => $request->boolean('aktif')]);
        LogAktivitas::catat('Ubah pengaturan', "Jenis surat {$jenis->nama_jenis}".($jenis->aktif ? '' : ', nonaktif'));

        return back()->with('sukses', "{$jenis->nama_jenis} disimpan.");
    }
}
