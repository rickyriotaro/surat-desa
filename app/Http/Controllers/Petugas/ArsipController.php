<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Services\PenerbitSurat;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $saring = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'integer'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $daftar = ArsipSurat::with('permohonan.jenis', 'petugas')
            ->when($saring['cari'] ?? null, function ($q, $cari) {
                $pola = '%'.addcslashes($cari, '%_\\').'%';
                $q->where(fn ($q) => $q->where('nomor_surat', 'like', $pola)
                    ->orWhereHas('permohonan', fn ($q) => $q->where('nama', 'like', $pola)));
            })
            ->when($saring['jenis'] ?? null, fn ($q, $jenis) => $q->whereHas('permohonan', fn ($q) => $q->where('id_jenis', $jenis)))
            ->when($saring['tahun'] ?? null, fn ($q, $tahun) => $q->where('tahun', $tahun))
            ->latest('id_arsip')->paginate(15)->withQueryString();

        return view('petugas.arsip', [
            'daftar' => $daftar, 'saring' => $saring,
            'daftarJenis' => JenisSurat::orderBy('nama_jenis')->get(),
            'daftarTahun' => ArsipSurat::distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    /** Halaman Cetak Surat: surat yang sudah terbit, yang belum dicetak didahulukan. */
    public function antreanCetak(Request $request)
    {
        $data = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'tampil' => ['nullable', 'string', 'in:belum,sudah,semua'],
        ]);
        $cari = $data['cari'] ?? null;
        // Kalau mencari tanpa memilih tab, cari di semua surat.
        $tampil = $data['tampil'] ?? ($cari ? 'semua' : 'belum');

        $daftar = ArsipSurat::with('permohonan.jenis')
            ->when($tampil === 'belum', fn ($q) => $q->whereNull('tanggal_cetak')->oldest('id_arsip'))
            ->when($tampil === 'sudah', fn ($q) => $q->whereNotNull('tanggal_cetak')->latest('tanggal_cetak'))
            ->when($tampil === 'semua', fn ($q) => $q->latest('id_arsip'))
            ->when($cari, function ($q, $cari) {
                $pola = '%'.addcslashes(trim($cari), '%_\\').'%';
                $q->where(fn ($q) => $q->where('nomor_surat', 'like', $pola)
                    ->orWhereHas('permohonan', fn ($q) => $q->where('nama', 'like', $pola)->orWhere('nomor_referensi', 'like', $pola)));
            })
            ->paginate(15)->withQueryString();

        return view('petugas.cetak', [
            'daftar' => $daftar, 'cari' => $cari, 'tampil' => $tampil,
            'jumlahBelum' => ArsipSurat::whereNull('tanggal_cetak')->count(),
        ]);
    }

    /** Membuka PDF di browser untuk dicetak. */
    public function cetak(ArsipSurat $arsip, PenerbitSurat $penerbit)
    {
        $pdf = $penerbit->bacaArsip($arsip);
        $arsip->update(['tanggal_cetak' => now()]);
        LogAktivitas::catat('Cetak surat', "Nomor surat {$arsip->nomor_surat}", $arsip->permohonan);

        return $this->kirim($pdf, $arsip, 'inline');
    }

    public function unduh(ArsipSurat $arsip, PenerbitSurat $penerbit)
    {
        $pdf = $penerbit->bacaArsip($arsip);
        LogAktivitas::catat('Unduh surat', "Nomor surat {$arsip->nomor_surat}", $arsip->permohonan);

        return $this->kirim($pdf, $arsip, 'attachment');
    }

    private function kirim(string $pdf, ArsipSurat $arsip, string $cara)
    {
        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $cara.'; filename="'.$arsip->namaUnduhan().'"',
        ]);
    }
}
