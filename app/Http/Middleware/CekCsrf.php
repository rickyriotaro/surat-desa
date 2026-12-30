<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

/** Token CSRF hanya dikirim lewat form, jadi cookie XSRF-TOKEN tidak diperlukan. */
class CekCsrf extends ValidateCsrfToken
{
    protected $addHttpCookie = false;
}
