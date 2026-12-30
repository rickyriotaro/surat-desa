<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermohonanRequest;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Models\PermohonanSurat;
use App\Services\PenerbitSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $saring = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', Rule::in(PermohonanSurat::SEMUA_STATUS)],
            'jenis' => ['nullable', 'integer'],
        ]);

        $daftar = PermohonanSurat::with('jenis')
            ->when($saring['cari'] ?? null, fn ($q, $cari) => $q->where(fn ($q) => $q
                ->where('nama', 'like', '%'.addcslashes($cari, '%_\\').'%')
                ->orWhere('nomor_referensi', strtoupper(trim($cari)))))
            ->when($saring['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($saring['jenis'] ?? null, fn ($q, $jenis) => $q->where('id_jenis', $jenis))
            ->latest('id_permohonan')->paginate(15)->withQueryString();

        return view('petugas.permohonan', ['daftar' => $daftar, 'saring' => $saring, 'daftarJenis' => JenisSurat::orderBy('nama_jenis')->get()]);
    }

    public function lihat(PermohonanSurat $permohonan)
    {
        LogAktivitas::catat('Lihat data', "Referensi {$permohonan->nomor_referensi}", $permohonan);

        return view('petugas.detail', [
            'p' => $permohonan->load('jenis', 'arsip', 'verifikator'),
            'riwayat' => LogAktivitas::with('user')->where('id_permohonan', $permohonan->id_permohonan)
                ->where('aktivitas', '!=', 'Lihat data')->latest('id_log')->limit(20)->get(),
        ]);
    }

    public function ubah(PermohonanSurat $permohonan)
    {
        if (! $permohonan->menunggu()) {
            return $this->sudahDiproses($permohonan);
        }

        return view('petugas.ubah', ['p' => $permohonan->load('jenis'), 'jenis' => $permohonan->jenis]);
    }

    public function simpan(PermohonanRequest $request, PermohonanSurat $permohonan)
    {
        $berhasil = DB::transaction(function () use ($request, $permohonan) {
            $p = PermohonanSurat::lockForUpdate()->findOrFail($permohonan->id_permohonan);
            if (! $p->menunggu()) {
                return false;
            }
            $p->fill($request->validated());
            $berubah = array_keys($p->getDirty());
            if ($berubah) {
                $p->save();
                // Hanya nama kolomnya yang dicatat, isinya tidak, karena data pribadi.
                LogAktivitas::catat('Ubah data', "Referensi {$p->nomor_referensi}, kolom: ".implode(', ', $berubah), $p);
            }

            return true;
        });

        return $berhasil
            ? redirect()->route('petugas.permohonan.lihat', $permohonan)->with('sukses', 'Data pemohon disimpan.')
            : $this->sudahDiproses($permohonan);
    }

    public function pratinjau(PermohonanSurat $permohonan, PenerbitSurat $penerbit)
    {
        return response($penerbit->buatPdf($permohonan, null), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Pratinjau.pdf"',
        ]);
    }

    public function setujui(Request $request, PermohonanSurat $permohonan, PenerbitSurat $penerbit)
    {
        $arsip = $penerbit->terbitkan($permohonan, $request->user());

        return $arsip
            ? redirect()->route('petugas.permohonan.lihat', $permohonan)->with('sukses', "Surat terbit dengan nomor {$arsip->nomor_surat} dan sudah masuk arsip.")
            : $this->sudahDiproses($permohonan);
    }

    public function tolak(Request $request, PermohonanSurat $permohonan)
    {
        $data = $request->validate(
            ['alasan_penolakan' => ['required', 'string', 'min:5', 'max:500', 'regex:/^[^<>]*$/u']],
            [], ['alasan_penolakan' => 'alasan penolakan']
        );

        $berhasil = DB::transaction(function () use ($data, $request, $permohonan) {
            $p = PermohonanSurat::lockForUpdate()->findOrFail($permohonan->id_permohonan);
            if (! $p->menunggu()) {
                return false;
            }
            $p->status = PermohonanSurat::DITOLAK;
            $p->alasan_penolakan = $data['alasan_penolakan'];
            $p->id_verifikator = $request->user()->id_user;
            $p->tanggal_verifikasi = now();
            $p->save();
            LogAktivitas::catat('Tolak surat', "Referensi {$p->nomor_referensi}", $p);

            return true;
        });

        return $berhasil
            ? redirect()->route('petugas.permohonan.lihat', $permohonan)->with('sukses', 'Permohonan ditolak. Warga bisa membaca alasannya di halaman cek status.')
            : $this->sudahDiproses($permohonan);
    }

    private function sudahDiproses(PermohonanSurat $permohonan)
    {
        return redirect()->route('petugas.permohonan.lihat', $permohonan)
            ->with('gagal', 'Permohonan ini sudah diproses, jadi tidak bisa diubah lagi.');
    }
}
