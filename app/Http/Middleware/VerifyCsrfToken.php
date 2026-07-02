<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URI yang dikecualikan dari pengecekan CSRF token.
     * Form mahasiswa dikecualikan karena diakses dari device lain (LAN)
     */
    protected $except = [
        '/laporan/form',
    ];
}