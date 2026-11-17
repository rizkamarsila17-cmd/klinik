<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();
        if (! $user || ! $user->is_active || ! in_array($user->role, $peran, true)) {
            abort(403, 'Anda tidak berhak membuka halaman ini.');
        }

        return $next($request);
    }
}