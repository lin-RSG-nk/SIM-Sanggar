<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Memeriksa apakah pengguna memiliki salah satu role yang diizinkan.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        // Pastikan pengguna sudah login.
        if (! $user) {
            return redirect()->route('login');
        }

        // Ambil role pengguna dari relasi database.
        $roleSlug = $user->role?->slug;

        // Tolak jika role tidak sesuai dengan halaman yang diakses.
        if (! $roleSlug || ! in_array($roleSlug, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}