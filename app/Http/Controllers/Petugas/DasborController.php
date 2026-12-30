<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\LogAktivitas;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class DasborController extends Controller
{
    public function __invoke()
    {
        $jumlah = PermohonanSurat::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $perJenis = JenisSurat::orderBy('nama_jenis')->get()->map(fn ($j) => [
            'nama' => $j->nama_jenis,
            'total' => PermohonanSurat::where('id_jenis', $j->id_jenis)->count(),
        ]);

        return view('petugas.dasbor', [
            'jumlah' => $jumlah,
            'perJenis' => $perJenis,
            'terbitBulanIni' => ArsipSurat::where('tanggal_terbit', '>=', now()->startOfMonth())->count(),
            // Yang paling lama menunggu ditaruh di atas supaya dikerjakan duluan.
            'antrean' => Gate::allows('kelola-surat')
                ? PermohonanSurat::with('jenis')->where('status', PermohonanSurat::MENUNGGU)->orderBy('tanggal_pengajuan')->limit(8)->get()
                : null,
            'logTerbaru' => Gate::allows('kelola-sistem')
                ? LogAktivitas::with('user')->latest('id_log')->limit(8)->get()
                : null,
            'operatorAktif' => User::where('role', User::OPERATOR)->where('aktif', true)->count(),
        ]);
    }
}
