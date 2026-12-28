<?php

namespace App\Http\Middleware;

use App\Enums\Peran;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        abort_unless($request->user()?->punyaPeran(Peran::from($peran)), 403, 'Anda tidak berhak mengakses halaman ini.');

        return $next($request);
    }
}