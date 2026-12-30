<?php

namespace App\Http\Requests;

use App\Models\JenisSurat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi sisi server untuk SR-01, SR-03, dan SR-11 (Tabel 3.8). */
class PermohonanRequest extends FormRequest
{
    private ?JenisSurat $jenis = null;

    /** Warga memilih jenis surat lewat dropdown. Petugas mengoreksi permohonan yang jenisnya sudah tetap. */
    public function jenis(): ?JenisSurat
    {
        if ($permohonan = $this->route('permohonan')) {
            return $permohonan->jenis;
        }
        $kode = $this->input('jenis_surat');

        return $this->jenis ??= is_string($kode)
            ? JenisSurat::where('aktif', true)->where('kode_template', $kode)->first()
            : null;
    }

    public function authorize(): bool
    {
        return true; // Hak akses diatur di routes/web.php
    }

    protected function prepareForValidation(): void
    {
        // Orang sering mengetik NIK dan nomor HP dengan spasi atau tanda hubung.
        foreach (['nik', 'no_hp'] as $kolom) {
            if (is_string($this->input($kolom))) {
                $this->merge([$kolom => preg_replace('/[\s-]+/', '', $this->input($kolom))]);
            }
        }
    }

    public function rules(): array
    {
        // Huruf, spasi, titik, koma, petik, dan tanda hubung (contoh: Nur'aini, S.Pd.).
        $nama = ['required', 'string', 'max:100', "regex:/^[\pL][\pL\s.,'’-]*$/u"];
        // Tanda < dan > ditolak sebagai lapisan tambahan di atas escape Blade.
        $teks = ['required', 'string', 'regex:/^[^<>]*$/u'];

        $aturan = [
            'nik' => ['required', 'string', 'digits:16'],
            'nama' => $nama,
            'tempat_lahir' => $nama,
            'tanggal_lahir' => ['required', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'jenis_kelamin' => ['required', 'string', Rule::in(config('surat.jenis_kelamin'))],
            'agama' => ['required', 'string', Rule::in(config('surat.agama'))],
            'pekerjaan' => [...$teks, 'max:100'],
            'alamat' => [...$teks, 'max:255'],
            'no_hp' => ['required', 'string', 'digits_between:10,15'],
            'keperluan' => [...$teks, 'max:255'],
        ];

        if (! $this->route('permohonan')) {
            // Hanya jenis surat yang tersedia di daftar yang diterima.
            $aturan['jenis_surat'] = ['required', 'string', Rule::exists('jenis_surat', 'kode_template')->where('aktif', true)];
        }

        foreach ($this->jenis()?->isianTambahan() ?? [] as $kolom => $label) {
            $aturan["data_tambahan.{$kolom}"] = [...$teks, 'max:150'];
        }

        return $aturan;
    }

    public function attributes(): array
    {
        $label = [
            'nik' => 'NIK', 'no_hp' => 'nomor HP', 'nama' => 'nama lengkap',
            'tempat_lahir' => 'tempat lahir', 'tanggal_lahir' => 'tanggal lahir',
            'jenis_kelamin' => 'jenis kelamin', 'jenis_surat' => 'jenis surat',
        ];
        foreach ($this->jenis()?->isianTambahan() ?? [] as $kolom => $nama) {
            $label["data_tambahan.{$kolom}"] = mb_strtolower($nama);
        }

        return $label;
    }

    public function messages(): array
    {
        return ['jenis_surat.exists' => 'Pilih jenis surat dari daftar.', 'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.'];
    }
}
