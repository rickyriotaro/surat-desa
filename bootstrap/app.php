<?php

use App\Http\Middleware\CekCsrf;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SesiPetugas;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Hanya percaya proxy di komputer sendiri (misalnya ngrok saat demo), supaya https dan IP pengunjung terbaca benar.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->prepend(SecurityHeaders::class);
        $middleware->web(replace: [ValidateCsrfToken::class => CekCsrf::class]);
        $middleware->alias(['sesi.petugas' => SesiPetugas::class]);
        $middleware->redirectGuestsTo(fn () => route('masuk'));
        $middleware->redirectUsersTo(fn () => route('petugas.dasbor'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // SR-10: detail error hanya masuk storage/logs, pengguna melihat resources/views/errors.
        $exceptions->dontFlash(['password', 'password_lama', 'password_confirmation', 'nik']);
    })->create();
