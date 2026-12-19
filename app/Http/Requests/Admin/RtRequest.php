<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $rtId = $this->route('rt')?->id;

        return [
            'nomor_rt' => ['required', 'string', 'max:10', Rule::unique('rt', 'nomor_rt')->ignore($rtId)],
            'nama_rt' => ['required', 'string', 'max:60'],
            'ketua_rt_nama' => ['nullable', 'string', 'max:120'],
            'ketua_rt_telepon' => ['nullable', 'string', 'max:20'],
            'alamat_sekretariat' => ['nullable', 'string', 'max:500'],
            'jumlah_kk' => ['required', 'integer', 'min:0'],
            'jumlah_jiwa' => ['required', 'integer', 'min:0'],
            'jumlah_laki' => ['required', 'integer', 'min:0'],
            'jumlah_perempuan' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
