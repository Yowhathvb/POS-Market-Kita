<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     * Allow authenticated users with role 'admin' or 'admin_root' (or specific required role).
     */
    public function handle(Request $request, Closure $next, ?string $requiredRole = null): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman administrator.');
        }

        if ($requiredRole === 'admin_root') {
            if ($user->role !== 'admin_root') {
                abort(403, 'Akses Ditolak. Halaman /admin-root hanya dapat diakses oleh akun dengan role admin_root.');
            }

            return $next($request);
        }

        if (!in_array($user->role, ['admin', 'admin_root'], true)) {
            abort(403, 'Akses Ditolak. Halaman /admin hanya dapat diakses oleh akun dengan role administrator.');
        }

        return $next($request);
    }
}
