<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan formulir login Panel Admin RW 01.
     */
    public function showLoginForm(): View
    {
        return view('admin.auth.login');
    }

    /**
     * Proses autentikasi multi-level (Super Admin, Pengurus/Bendahara, Ketua RT)
     * dengan perlindungan Rate Limiting dan Session Regeneration.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $loginInput = trim($request->input('login'));
        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Izinkan login menggunakan alamat email maupun username
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $field => $loginInput,
            'password' => $request->input('password'),
            'is_active' => true,
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => 'Email/username atau kata sandi salah, atau akun tidak aktif.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        // Catat waktu login terakhir untuk audit
        $user = Auth::user()?->loadMissing('role');
        $user?->forceFill(['last_login_at' => now()])->save();

        if ($user?->isWarga()) {
            return redirect()->intended(route('public.layanan'));
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Logout aman dengan invalidasi sesi dan regenerasi token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda berhasil keluar dari akun Anda.');
    }
}
