<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\PermohonanSurat;
use App\Services\PenerbitSurat;
use Illuminate\Http\Request;

/**
 * Cek status memakai NIK dan nomor referensi sekaligus.
 * Setelah cocok, ID permohonan disimpan di session dan tidak pernah muncul di URL,
 * jadi warga tidak bisa membuka surat orang lain dengan mengganti alamat.
 */
class StatusController extends Controller
{
    public function form()
    {
        return view('publik.status');
    }

    public function cek(Request $request)
    {
        $nik = $request->input('nik');
        $nomor = $request->input('nomor_referensi');
        $request->merge([
            'nik' => is_string($nik) ? preg_replace('/[\s-]+/', '', $nik) : $nik,
            'nomor_referensi' => is_string($nomor) ? strtoupper(trim($nomor)) : $nomor,
        ]);
        $data = $request->validate([
            'nik' => ['required', 'string', 'digits:16'],
            'nomor_referensi' => ['required', 'string', 'regex:/^TL(-[0-9A-Z]{4}){3}$/'],
        ], ['nomor_referensi.regex' => 'Tulis nomor referensi seperti contoh: TL-AB23-CD45-EF67.'],
            ['nik' => 'NIK', 'nomor_referensi' => 'nomor referensi']);

        $p = PermohonanSurat::where('nomor_referensi', $data['nomor_referensi'])->first();

        // Pesannya sengaja sama supaya orang tidak tahu bagian mana yang salah.
        if (! $p || ! hash_equals($p->nik, $data['nik'])) {
            return back()->withInput($request->only('nomor_referensi'))
                ->withErrors(['nomor_referensi' => 'NIK dan nomor referensi tidak cocok. Periksa lagi keduanya.']);
        }

        $request->session()->regenerate();
        $request->session()->put('akses_permohonan', [
            'id' => $p->id_permohonan,
            'sampai' => now()->addMinutes(config('surat.akses_warga_menit'))->timestamp,
        ]);

        return redirect()->route('status.hasil');
    }

    public function hasil()
    {
        $p = $this->permohonanDibuka();

        return $p ? view('publik.hasil', ['p' => $p]) : redirect()->route('status');
    }

    public function unduh(PenerbitSurat $penerbit)
    {
        $p = $this->permohonanDibuka();
        if (! $p) {
            return redirect()->route('status');
        }
        abort_unless($p->status === PermohonanSurat::SELESAI && $p->arsip, 404);

        $pdf = $penerbit->bacaArsip($p->arsip);
        LogAktivitas::catat('Unduh surat', "Diunduh warga, nomor surat {$p->arsip->nomor_surat}", $p);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$p->arsip->namaUnduhan().'"',
        ]);
    }

    private function permohonanDibuka(): ?PermohonanSurat
    {
        $akses = session('akses_permohonan');
        if (! $akses || $akses['sampai'] < now()->timestamp) {
            session()->forget('akses_permohonan');

            return null;
        }

        return PermohonanSurat::with('jenis', 'arsip')->find($akses['id']);
    }
}
