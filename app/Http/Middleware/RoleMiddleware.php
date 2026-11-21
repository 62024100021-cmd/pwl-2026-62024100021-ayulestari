<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Izinkan request hanya jika role user termasuk dalam daftar $roles.
     *
     * Contoh pemakaian di route: role:admin,registration
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Belum login (authentication belum terjadi) -> 401
        if (! $request->user()) {
            abort(401);
        }

        // 2. Sudah login tetapi role tidak diizinkan -> 403
        if (! $request->user()->hasRole(...$roles)) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        // 3. Role cocok: teruskan ke controller
        return $next($request);
    }
}