<?php

namespace App\Services;

use App\Models\ArsipSurat;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\PermohonanSurat;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/** Membuat PDF surat, memberi nomor, dan menyimpannya ke arsip. */
class PenerbitSurat
{
    private const ROMAWI = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    /** Mengembalikan null kalau permohonan ternyata sudah diproses petugas lain. */
    public function terbitkan(PermohonanSurat $permohonan, User $petugas): ?ArsipSurat
    {
        $file = null;

        try {
            return DB::transaction(function () use ($permohonan, $petugas, &$file) {
                // Kunci baris ini supaya dua petugas tidak menerbitkan surat yang sama.
                $data = PermohonanSurat::lockForUpdate()->findOrFail($permohonan->id_permohonan);
                if (! $data->menunggu()) {
                    return null;
                }

                // Kunci penomoran supaya dua surat tidak mendapat nomor yang sama.
                Pengaturan::where('kunci', 'format_nomor')->lockForUpdate()->first();

                $sekarang = now();
                $urutan = (int) ArsipSurat::where('tahun', $sekarang->year)->max('urutan') + 1;
                $desa = Pengaturan::semua();
                $nomor = strtr($desa['format_nomor'], [
                    '{kode}' => $data->jenis->kode_nomor,
                    '{urut}' => str_pad((string) $urutan, 3, '0', STR_PAD_LEFT),
                    '{bulan}' => self::ROMAWI[$sekarang->month - 1],
                    '{tahun}' => $sekarang->year,
                ]);

                $pdf = $this->buatPdf($data, $nomor);
                $file = 'surat/'.$sekarang->year.'/'.Str::uuid().'.pdf';
                if (! Storage::disk('local')->put($file, $pdf)) {
                    throw new \RuntimeException('File surat gagal disimpan.');
                }

                $arsip = ArsipSurat::create([
                    'id_permohonan' => $data->id_permohonan,
                    'id_user' => $petugas->id_user,
                    'nomor_surat' => $nomor,
                    'tahun' => $sekarang->year,
                    'urutan' => $urutan,
                    'file_surat' => $file,
                    'hash_file' => hash('sha256', $pdf),
                    'tanggal_terbit' => $sekarang,
                ]);

                $data->status = PermohonanSurat::SELESAI;
                $data->id_verifikator = $petugas->id_user;
                $data->tanggal_verifikasi = $sekarang;
                $data->save();

                LogAktivitas::catat('Setujui surat', "Nomor surat {$nomor}, referensi {$data->nomor_referensi}", $data, $petugas);

                return $arsip;
            });
        } catch (Throwable $e) {
            if ($file) {
                Storage::disk('local')->delete($file);
            }
            throw $e;
        }
    }

    public function buatPdf(PermohonanSurat $permohonan, ?string $nomor): string
    {
        $template = $permohonan->jenis->kode_template;
        abort_unless(array_key_exists($template, config('surat.template')), 404);

        $desa = Pengaturan::semua();
        $html = view('surat.'.$template, [
            'p' => $permohonan,
            'desa' => $desa,
            'nomor' => $nomor ?? '(nomor dibuat saat disetujui)',
            'pratinjau' => $nomor === null,
            'logo' => $this->logoUntukPdf($desa['logo']),
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->render();

        $opsi = new Options();
        $opsi->setIsRemoteEnabled(false);
        $opsi->setIsPhpEnabled(false);
        $opsi->setTempDir(storage_path('framework/cache'));
        $dompdf = new Dompdf($opsi);
        $dompdf->setPaper('A4');
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Membaca PDF arsip sekaligus memastikan isinya belum berubah sejak diterbitkan. */
    public function bacaArsip(ArsipSurat $arsip): string
    {
        $isi = Storage::disk('local')->get($arsip->file_surat);
        if ($isi === null || ! hash_equals($arsip->hash_file, hash('sha256', $isi))) {
            LogAktivitas::catat('File arsip rusak', "File surat {$arsip->nomor_surat} hilang atau berubah", $arsip->permohonan);
            abort(500);
        }

        return $isi;
    }

    private function logoUntukPdf(string $logo): ?string
    {
        if ($logo === '' || ! Storage::disk('local')->exists($logo)) {
            return null;
        }

        return 'data:'.Storage::disk('local')->mimeType($logo).';base64,'.base64_encode(Storage::disk('local')->get($logo));
    }
}
