<?php

namespace App\Http\Requests\Admin;

use App\Models\Galeri;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus']) ?? false;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('POST');

        return [
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(array_keys(Galeri::KATEGORI_LABELS))],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'file_path' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
