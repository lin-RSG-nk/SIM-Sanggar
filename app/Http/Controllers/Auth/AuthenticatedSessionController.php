<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($request->input('username'))
            . '|' . $request->ip();

        // Membatasi percobaan login maksimal 5 kali per 60 detik.
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'username' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (! Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => 'Username atau password tidak sesuai.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        // Mengganti session ID setelah login berhasil.
        $request->session()->regenerate();

        $user = $request->user();
        $defaultUrl = route($this->resolveDefaultRouteName($user));

        if (! $this->isIntendedUrlAllowed($request, $user)) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended($defaultUrl);
    }

    /**
     * Menentukan named route fitur pertama sesuai role (mengecualikan Dashboard).
     */
    private function resolveDefaultRouteName(?User $user): string
    {
        $candidate = match ($user?->role?->slug) {
            'admin' => 'admin.users.index',
            'kasir' => 'kasir.members.index',
            'owner' => 'owner.reports.index',
            default => null,
        };

        if ($candidate !== null && Route::has($candidate)) {
            return $candidate;
        }

        return Route::has('profile.show') ? 'profile.show' : 'dashboard';
    }

    /**
     * Memastikan URL intended di session valid dan sesuai hak akses role pengguna.
     */
    private function isIntendedUrlAllowed(Request $request, ?User $user): bool
    {
        $intended = $request->session()->get('url.intended');

        if (! is_string($intended) || $intended === '') {
            return false;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $intended) === 1) {
            return false;
        }

        $trimmed = ltrim($intended);

        if (str_starts_with($trimmed, '//') || str_starts_with($trimmed, '\\')) {
            return false;
        }

        $parts = parse_url($intended);

        if ($parts === false) {
            return false;
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        if (isset($parts['scheme'])) {
            if (! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
                return false;
            }

            if (! isset($parts['host']) || $parts['host'] === '') {
                return false;
            }
        }

        if (isset($parts['host']) && strcasecmp($parts['host'], $request->getHost()) !== 0) {
            return false;
        }

        if (isset($parts['port']) && (int) $parts['port'] !== (int) $request->getPort()) {
            return false;
        }

        $rawPath = (string) ($parts['path'] ?? '');

        if ($rawPath === '' || ! str_starts_with($rawPath, '/')) {
            return false;
        }

        if (! $this->isCleanPath($rawPath)) {
            return false;
        }

        if (in_array($rawPath, ['/', '/login', '/dashboard'], true)) {
            return false;
        }

        if ($rawPath === '/profile' || str_starts_with($rawPath, '/profile/')) {
            return true;
        }

        return match ($user?->role?->slug) {
            'admin' => str_starts_with($rawPath, '/admin/'),
            'kasir' => str_starts_with($rawPath, '/kasir/'),
            'owner' => str_starts_with($rawPath, '/owner/'),
            default => false,
        };
    }

    /**
     * Menolak backslash serta segmen path traversal (. atau ..), termasuk bentuk encoded/double-encoded.
     */
    private function isCleanPath(string $rawPath): bool
    {
        $candidate = $rawPath;

        for ($i = 0; $i < 4; $i++) {
            if (str_contains($candidate, '\\') || preg_match('/[\x00-\x1F\x7F]/', $candidate) === 1) {
                return false;
            }

            foreach (explode('/', $candidate) as $segment) {
                if ($segment === '.' || $segment === '..') {
                    return false;
                }
            }

            $decoded = rawurldecode($candidate);

            if ($decoded === $candidate) {
                return true;
            }

            $candidate = $decoded;
        }

        if (rawurldecode($candidate) !== $candidate) {
            return false;
        }

        if (str_contains($candidate, '\\') || preg_match('/[\x00-\x1F\x7F]/', $candidate) === 1) {
            return false;
        }

        foreach (explode('/', $candidate) as $segment) {
            if ($segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }

    /**
     * Mengakhiri session pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}