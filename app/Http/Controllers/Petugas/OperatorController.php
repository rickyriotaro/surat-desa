<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Admin mengelola akun operator. Akun tidak dihapus, hanya dinonaktifkan, supaya log tetap utuh. */
class OperatorController extends Controller
{
    public function index()
    {
        return view('petugas.operator', ['daftar' => User::where('role', User::OPERATOR)->orderBy('nama')->paginate(15)]);
    }

    public function tambah()
    {
        return view('petugas.operator-form', ['operator' => new User(['aktif' => true])]);
    }

    public function simpan(Request $request)
    {
        $data = $this->validasi($request);
        $operator = User::create([...$data, 'role' => User::OPERATOR, 'aktif' => true]);
        LogAktivitas::catat('Kelola operator', "Menambah {$operator->username}");

        return redirect()->route('petugas.operator')->with('sukses', "Akun {$operator->username} dibuat.");
    }

    public function ubah(User $operator)
    {
        abort_unless($operator->isOperator(), 404);

        return view('petugas.operator-form', ['operator' => $operator]);
    }

    public function perbarui(Request $request, User $operator)
    {
        abort_unless($operator->isOperator(), 404);
        $data = $this->validasi($request, $operator);
        $gantiPassword = ! empty($data['password']);
        if (! $gantiPassword) {
            unset($data['password']);
        }
        $operator->update([...$data, 'aktif' => $request->boolean('aktif')]);
        LogAktivitas::catat('Kelola operator', "Mengubah {$operator->username}"
            .($gantiPassword ? ', password diganti' : '')
            .($operator->aktif ? '' : ', akun nonaktif'));

        return redirect()->route('petugas.operator')->with('sukses', "Akun {$operator->username} disimpan.");
    }

    private function validasi(Request $request, ?User $operator = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[^<>]*$/u'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[a-z0-9._]+$/', Rule::unique('users', 'username')->ignore($operator?->id_user, 'id_user')],
            'email' => ['nullable', 'string', 'email', 'max:150'],
            'password' => [$operator ? 'nullable' : 'required', 'string', 'max:72', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['username.regex' => 'Username hanya boleh huruf kecil, angka, titik, dan garis bawah.']);
    }
}
