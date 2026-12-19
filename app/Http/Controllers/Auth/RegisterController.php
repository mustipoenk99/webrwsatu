<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan formulir registrasi akun warga RW 01.
     */
    public function showRegistrationForm(): View
    {
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('auth.register', compact('daftarRt'));
    }

    /**
     * Daftarkan akun warga baru, enkripsi NIK, dan login otomatis ke layanan surat.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $wargaRole = Role::query()->firstOrCreate(
            ['slug' => Role::WARGA],
            [
                'name' => 'Warga RW 01',
                'description' => 'Warga terdaftar yang dapat mengajukan dan mencetak surat.',
            ]
        );

        $user = User::create([
            'role_id' => $wargaRole->id,
            'rt_id' => $validated['rt_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'nik' => Crypt::encryptString($validated['nik']),
            'alamat' => $validated['alamat'],
            'password' => $validated['password'], // otomatis di-hash Bcrypt oleh cast User
            'is_active' => true,
            'last_login_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('public.layanan')
            ->with('success_surat', 'Registrasi akun warga berhasil! Anda sekarang dapat mengentri pengajuan surat secara online.');
    }
}
