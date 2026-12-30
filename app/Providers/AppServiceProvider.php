<?php

namespace App\Providers;

use App\Models\Pengaturan;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // SR-04 dan SR-05: hak akses tiap peran (Tabel 3.7). Selain ini ditolak.
        Gate::define('kelola-surat', fn (User $u) => $u->isOperator()
            || ($u->isAdmin() && config('surat.admin_bisa_verifikasi')));
        Gate::define('kelola-sistem', fn (User $u) => $u->isAdmin());

        // Membatasi percobaan supaya nomor referensi dan form tidak bisa dibombardir.
        RateLimiter::for('pengajuan', fn (Request $r) => [
            Limit::perMinute(5)->by('ajukan-menit|'.$r->ip()),
            Limit::perHour(30)->by('ajukan-jam|'.$r->ip()),
        ]);
        RateLimiter::for('cek-status', fn (Request $r) => [
            Limit::perMinute(10)->by('cek-menit|'.$r->ip()),
            Limit::perHour(60)->by('cek-jam|'.$r->ip()),
        ]);

        View::composer(['layout.publik', 'layout.petugas', 'publik.*', 'petugas.dasbor'], function ($view) {
            static $desa = null;
            $view->with('desa', $desa ??= Pengaturan::semua());
        });
        View::composer('layout.menu-petugas', function ($view) {
            $view->with('jumlahMenunggu', Gate::allows('kelola-surat')
                ? PermohonanSurat::where('status', PermohonanSurat::MENUNGGU)->count() : 0);
        });
    }
}
