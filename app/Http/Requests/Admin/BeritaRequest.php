<?php

namespace App\Http\Requests\Admin;

use App\Models\Berita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus']) ?? false;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', Rule::in(array_keys(Berita::KATEGORI_LABELS))],
            'ringkasan' => ['nullable', 'string', 'max:600'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'lokasi_kegiatan' => ['nullable', 'string', 'max:160'],
            'is_pinned' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(array_keys(Berita::STATUS_LABELS))],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul berita/agenda wajib diisi.',
            'konten.required' => 'Isi konten artikel tidak boleh kosong.',
            'gambar.max' => 'Ukuran gambar maksimal adalah 2 MB.',
        ];
    }
}
