<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh memperbarui akun pengguna.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->getKey()),
            ],
            'role' => ['required', 'string', Rule::in(User::ROLE_VALUES)],
            'nim_nip' => ['nullable', 'string', 'max:30'],
            'program_studi_id' => ['nullable', 'integer', Rule::exists('program_studis', 'id')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * Cegah admin terakhir kehilangan hak aksesnya.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var User|null $user */
                $user = $this->route('user');

                if (! $user instanceof User) {
                    return;
                }

                $newRole = $this->input('role');

                if (
                    $user->role === 'admin'
                    && $newRole !== 'admin'
                    && User::query()->where('role', 'admin')->count() <= 1
                ) {
                    $validator->errors()->add(
                        'role',
                        'Akun admin terakhir tidak dapat diubah menjadi role lain. Tambahkan admin lain terlebih dahulu.'
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'nim_nip.max' => 'NIM/NIP maksimal 30 karakter.',
            'program_studi_id.exists' => 'Program studi yang dipilih tidak ditemukan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'email' => 'email',
            'role' => 'role',
            'nim_nip' => 'NIM/NIP',
            'program_studi_id' => 'program studi',
            'password' => 'password',
        ];
    }
}
