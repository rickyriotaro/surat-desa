<?php

namespace App\Http\Middleware;

use App\Models\LogAktivitas;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** SR-09: mengeluarkan petugas yang terlalu lama diam atau akunnya dinonaktifkan. */
class SesiPetugas
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $terakhir = (int) $request->session()->get('aktivitas_terakhir', 0);
        $habis = now()->timestamp - $terakhir > config('surat.timeout_menit') * 60;

        if ($habis || ! $user->aktif) {
            LogAktivitas::catat('Sesi habis', $user->aktif ? 'Keluar otomatis karena tidak ada aktivitas' : 'Akun dinonaktifkan');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('masuk')->with('info', $user->aktif
                ? 'Sesi kamu habis karena tidak ada aktivitas. Silakan masuk lagi.'
                : 'Akun kamu sudah dinonaktifkan. Hubungi admin desa.');
        }

        $request->session()->put('aktivitas_terakhir', now()->timestamp);

        return $next($request);
    }
}
