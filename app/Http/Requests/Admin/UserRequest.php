<?php

namespace App\Http\Requests\Admin;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        $isCreate = $this->isMethod('POST');
        $ketuaRtRoleId = Role::query()->where('slug', Role::KETUA_RT)->value('id');

        return [
            'role_id' => ['required', 'exists:roles,id'],
            'rt_id' => [
                Rule::requiredIf(fn () => (int) $this->input('role_id') === (int) $ketuaRtRoleId),
                'nullable',
                'exists:rt,id',
            ],
            'name' => ['required', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'rt_id.required' => 'Wilayah RT wajib dipilih untuk akun dengan peran Ketua RT.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
