<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KasRwRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus']) ?? false;
    }

    public function rules(): array
    {
        return [
            'tanggal_transaksi' => ['required', 'date'],
            'jenis' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'kategori' => ['required', 'string', 'max:80'],
            'sumber_atau_tujuan' => ['nullable', 'string', 'max:160'],
            'uraian' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:100', 'max:999999999999'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'is_verified' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nominal.min' => 'Nominal transaksi minimal Rp 100.',
        ];
    }
}
