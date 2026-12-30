<?php

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

// Jalan terakhir kalau admin lupa password: php artisan petugas:reset-password admin
Artisan::command('petugas:reset-password {username}', function (string $username) {
    $user = User::where('username', $username)->first();
    if (! $user) {
        $this->error('Username tidak ditemukan.');

        return 1;
    }
    $baru = Str::password(14, symbols: false);
    $user->update(['password' => $baru]);
    LogAktivitas::catat('Ganti password', "Direset lewat server: {$username}", null, $user);
    $this->info("Password baru {$username}: {$baru}");
    $this->line('Masuk dengan password ini, lalu langsung ganti.');

    return 0;
})->purpose('Membuat password baru untuk petugas yang lupa password');
