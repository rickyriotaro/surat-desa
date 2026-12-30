<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LogController extends Controller
{
    public function __invoke(Request $request)
    {
        $saring = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'aktivitas' => ['nullable', 'string', Rule::in(LogAktivitas::AKTIVITAS)],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $daftar = LogAktivitas::with('user')
            ->when($saring['cari'] ?? null, function ($q, $cari) {
                $pola = '%'.addcslashes($cari, '%_\\').'%';
                $q->where(fn ($q) => $q->where('keterangan', 'like', $pola)->orWhere('ip_address', $cari)
                    ->orWhereHas('user', fn ($q) => $q->where('username', 'like', $pola)->orWhere('nama', 'like', $pola)));
            })
            ->when($saring['aktivitas'] ?? null, fn ($q, $a) => $q->where('aktivitas', $a))
            ->when($saring['dari'] ?? null, fn ($q, $t) => $q->where('waktu_log', '>=', $t.' 00:00:00'))
            ->when($saring['sampai'] ?? null, fn ($q, $t) => $q->where('waktu_log', '<=', $t.' 23:59:59'))
            ->latest('id_log')->paginate(25)->withQueryString();

        return view('petugas.log', ['daftar' => $daftar, 'saring' => $saring]);
    }
}
