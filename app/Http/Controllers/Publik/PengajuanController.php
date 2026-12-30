<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermohonanRequest;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Models\PermohonanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function form(Request $request)
    {
        $daftarJenis = JenisSurat::where('aktif', true)->orderBy('nama_jenis')->get();
        // Pilihan awal datang dari tombol di halaman Layanan, misalnya /ajukan?jenis=usaha.
        $dipilih = old('jenis_surat', $request->query('jenis'));

        return view('publik.form', [
            'daftarJenis' => $daftarJenis,
            'dipilih' => is_string($dipilih) ? $daftarJenis->firstWhere('kode_template', $dipilih) : null,
            'p' => new PermohonanSurat(),
        ]);
    }

    public function simpan(PermohonanRequest $request)
    {
        $jenis = $request->jenis();

        $permohonan = DB::transaction(function () use ($request, $jenis) {
            $p = new PermohonanSurat($request->validated());
            $p->id_jenis = $jenis->id_jenis;
            $p->nomor_referensi = PermohonanSurat::buatNomorReferensi();
            $p->status = PermohonanSurat::MENUNGGU;
            $p->tanggal_pengajuan = now();
            $p->save();
            LogAktivitas::catat('Pengajuan surat', "{$jenis->nama_jenis}, NIK {$p->nikSamar()}, referensi {$p->nomor_referensi}", $p);

            return $p;
        });

        $request->session()->put('referensi_baru', $permohonan->nomor_referensi);

        return redirect()->route('ajukan.berhasil');
    }

    public function berhasil()
    {
        $nomor = session('referensi_baru');

        return $nomor ? view('publik.berhasil', ['nomor' => $nomor]) : redirect()->route('ajukan');
    }
}
