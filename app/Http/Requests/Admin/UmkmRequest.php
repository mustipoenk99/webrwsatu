<?php

namespace App\Http\Requests\Admin;

use App\Models\Umkm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UmkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus']) ?? false;
    }

    public function rules(): array
    {
        return [
            'rt_id' => ['nullable', 'exists:rt,id'],
            'nama_usaha' => ['required', 'string', 'max:150'],
            'nama_pemilik' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(array_keys(Umkm::KATEGORI_LABELS))],
            'deskripsi' => ['required', 'string', 'max:1500'],
            'produk_unggulan' => ['nullable', 'string', 'max:255'],
            'kisaran_harga' => ['nullable', 'string', 'max:80'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam_operasional' => ['nullable', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
