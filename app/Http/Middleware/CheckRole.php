<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pastikan user sudah login, berstatus aktif, dan memiliki salah satu peran yang diizinkan.
     *
     * Contoh pemakaian di routes/admin.php:
     *   ->middleware('role:super_admin,pengurus')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses Panel Admin.');
        }

        $user = Auth::user();

        // Logout paksa jika akun dinonaktifkan oleh Super Admin saat sesi aktif
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin RW 01.');
        }

        if (!empty($roles) && !$user->hasRole($roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka modul ini.');
        }

        return $next($request);
    }
}
