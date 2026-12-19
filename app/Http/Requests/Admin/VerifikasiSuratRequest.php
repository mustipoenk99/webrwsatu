<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['super_admin', 'pengurus', 'ketua_rt']) ?? false;
    }

    public function rules(): array
    {
        $stage = $this->input('stage', 'rt');

        if ($stage === 'rw') {
            return [
                'status' => ['required', Rule::in(['diproses_rw', 'selesai', 'ditolak'])],
                'nomor_surat' => [
                    'nullable',
                    'string',
                    'max:80',
                    Rule::unique('layanan_surat', 'nomor_surat')->ignore($this->route('surat')?->id),
                ],
                'file_surat_hasil' => ['nullable', 'file', 'mimes:pdf', 'max:3072'],
                'catatan_verifikasi' => ['nullable', 'string', 'max:1000'],
            ];
        }

        // Tahap Verifikasi Ketua RT
        return [
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
            'catatan_verifikasi' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_verifikasi.required_if' => 'Alasan penolakan wajib diisi agar pemohon dapat melihatnya saat melacak surat.',
            'nomor_surat.unique' => 'Nomor surat tersebut sudah digunakan pada pengajuan lain.',
        ];
    }
}
