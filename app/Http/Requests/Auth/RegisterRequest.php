<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'rt_id' => ['required', 'exists:rt,id'],
            'nik' => ['required', 'digits:16'],
            'phone' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'rt_id.required' => 'Silakan pilih wilayah RT domisili Anda.',
            'nik.digits' => 'NIK wajib terdiri dari tepat 16 digit angka.',
            'email.unique' => 'Email tersebut sudah terdaftar. Silakan masuk melalui halaman Login.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ];
    }
}
