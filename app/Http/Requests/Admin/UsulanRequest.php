<?php

namespace App\Http\Requests\Admin;

use App\Models\KamusUsulan;
use App\Models\Rt;
use App\Models\Usulan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UsulanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && (
            $user->isSuperAdmin() ||
            $user->isPengurus() ||
            $user->isKetuaRt() ||
            $user->isWarga()
        );
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        // Ketua RT dan Warga dikunci ke RT akunnya masing-masing jika belum memilih / sebagai pengaman.
        if ($user && ($user->isKetuaRt() || $user->isWarga()) && $user->rt_id) {
            $this->merge(['rt_id' => $user->rt_id]);
        }
    }

    public function rules(): array
    {
        return [
            'jenis_usulan' => ['required', Rule::in(['musrenbang', 'rtb'])],
            'rt_id' => ['required', 'integer', Rule::exists('rt', 'id')],
            'kamus_usulan_id' => [
                'required',
                'integer',
                Rule::exists('kamus_usulans', 'id')->where(function ($query) {
                    $query->where('jenis_usulan', $this->input('jenis_usulan'))
                        ->where('is_active', true);
                }),
            ],
            'volume' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'permasalahan' => ['required', 'string', 'min:5', 'max:500'],
            'prioritas' => ['required', 'integer', 'min:1', 'max:999'],
            'kelompok_sasaran' => ['required', 'string', 'max:180'],
            'alamat_lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'tahun_usulan' => ['nullable', 'integer', 'min:2025', 'max:2035'],
            'lampiran_foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_usulan.required' => 'Pilih jenis usulan (Musrenbang atau RT Berkelas) terlebih dahulu.',
            'rt_id.required' => 'Wilayah RT pengusul wajib dipilih.',
            'kamus_usulan_id.required' => 'Pilih uraian kegiatan dari Kamus Usulan.',
            'kamus_usulan_id.exists' => 'Uraian usulan tidak sesuai dengan Kamus Usulan yang dipilih.',
            'volume.required' => 'Volume usulan wajib diisi.',
            'volume.gt' => 'Volume usulan harus lebih dari 0.',
            'permasalahan.required' => 'Permasalahan di lapangan wajib dijelaskan.',
            'permasalahan.max' => 'Permasalahan maksimal 500 karakter.',
            'kelompok_sasaran.required' => 'Kelompok sasaran wajib diisi.',
            'alamat_lokasi.required' => 'Alamat lengkap / lokasi kegiatan wajib diisi.',
            'lampiran_foto.mimes' => 'Lampiran hanya mendukung format JPG, PNG, WEBP, atau PDF.',
            'lampiran_foto.max' => 'Ukuran file lampiran maksimal 3 MB.',
        ];
    }

    /**
     * Validasi batas pagu nominal:
     * - RT Berkelas (RTB): total aktif per RT maksimal Rp 50.000.000
     * - Musrenbang: total aktif RW 01 maksimal Rp 63.000.000
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $kamus = KamusUsulan::query()->find((int) $this->input('kamus_usulan_id'));
            if (!$kamus) {
                return;
            }

            $jenis = $kamus->jenis_usulan;
            $limit = Usulan::maxBudgetForJenis($jenis);
            if ($limit === null) {
                return;
            }

            $tahun = (int) ($this->input('tahun_usulan') ?: 2028);
            $rtId = (int) $this->input('rt_id');
            $volume = round((float) $this->input('volume'), 2);
            $subtotalBaru = round($volume * (float) $kamus->harga_satuan, 2);

            $editingUsulan = $this->route('usulan');
            $excludeId = $editingUsulan instanceof Usulan ? $editingUsulan->id : null;

            // Saat mengedit usulan yang berstatus ditolak, hanya hitung total usulan aktif lainnya
            // (validasi ulang juga dijaga ketika status diaktifkan kembali di UsulanController::updateStatus).
            $usedBefore = Usulan::usedBudget(
                $jenis,
                $tahun,
                $jenis === 'rtb' ? $rtId : null,
                $excludeId
            );

            $projectedTotal = round($usedBefore + $subtotalBaru, 2);
            $remaining = max(0.0, round($limit - $usedBefore, 2));

            if ($projectedTotal > $limit) {
                $fmt = static fn (float $n): string => 'Rp ' . number_format($n, 0, ',', '.');
                if ($jenis === 'rtb') {
                    $rtNama = Rt::query()->find($rtId)?->nama_rt ?? 'RT terkait';
                    $msg = "Total usulan RT Berkelas {$rtNama} ({$fmt($projectedTotal)}) melebihi batas maksimal {$fmt($limit)}. "
                        . "Subtotal entrian ini {$fmt($subtotalBaru)}, sisa pagu tersedia {$fmt($remaining)}.";
                } else {
                    $msg = "Total usulan Musrenbang RW 01 ({$fmt($projectedTotal)}) melebihi batas maksimal {$fmt($limit)}. "
                        . "Subtotal entrian ini {$fmt($subtotalBaru)}, sisa pagu tersedia {$fmt($remaining)}.";
                }

                $validator->errors()->add('volume', $msg);
            }
        });
    }

    /**
     * Kembalikan kamus usulan tervalidasi untuk sinkronisasi harga & satuan server-side.
     */
    public function resolvedKamus(): KamusUsulan
    {
        return KamusUsulan::query()->findOrFail((int) $this->validated('kamus_usulan_id'));
    }
}
