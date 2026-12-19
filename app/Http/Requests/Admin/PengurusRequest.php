<?php

namespace App\Http\Requests\Admin;

use App\Models\Pengurus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengurusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus']) ?? false;
    }

    public function rules(): array
    {
        return [
            'rt_id' => ['nullable', 'exists:rt,id'],
            'nama' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:100'],
            'tingkatan' => ['required', Rule::in(array_keys(Pengurus::TINGKATAN_LABELS))],
            'periode' => ['required', 'string', 'max:30'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'bio_singkat' => ['nullable', 'string', 'max:500'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
