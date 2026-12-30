<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AkunController extends Controller
{
    public function form()
    {
        return view('petugas.akun');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'max:72', 'confirmed', 'different:password_lama', Password::min(8)->letters()->numbers()],
        ], [], ['password_lama' => 'password lama', 'password' => 'password baru']);

        $request->user()->update(['password' => $data['password']]);
        // Sesi di perangkat lain ikut keluar karena hash passwordnya sudah beda (middleware auth.session).
        $request->session()->regenerate();
        LogAktivitas::catat('Ganti password');

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}
