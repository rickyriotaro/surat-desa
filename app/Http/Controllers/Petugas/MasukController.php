<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class MasukController extends Controller
{
    private const MAKS_PERCOBAAN = 5;
    private const KUNCI_DETIK = 300;

    public function form()
    {
        return view('petugas.masuk');
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        // Mencegah brute force: 5 kali gagal, dikunci 5 menit.
        $kunci = 'masuk|'.mb_strtolower($data['username']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $menit = (int) ceil(RateLimiter::availableIn($kunci) / 60);
            throw ValidationException::withMessages(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$menit} menit."]);
        }

        if (! Auth::attempt([...$data, 'aktif' => true])) {
            RateLimiter::hit($kunci, self::KUNCI_DETIK);
            $user = User::where('username', $data['username'])->first();
            LogAktivitas::catat('Login gagal', $user ? "Username {$user->username}" : 'Username tidak terdaftar');
            throw ValidationException::withMessages(['username' => 'Username atau password salah.']);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate(); // mencegah session fixation
        $request->session()->put('aktivitas_terakhir', now()->timestamp);
        LogAktivitas::catat('Login');

        return redirect()->route('petugas.dasbor');
    }

    public function keluar(Request $request)
    {
        LogAktivitas::catat('Logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('info', 'Kamu sudah keluar.');
    }
}
