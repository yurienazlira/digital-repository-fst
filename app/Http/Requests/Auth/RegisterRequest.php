<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class, 'email'),
            ],
            'nim_nip' => ['nullable', 'string', 'max:30'],
            'program_studi_id' => [
                'required',
                'integer',
                Rule::exists('program_studis', 'id')->where('is_active', true),
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('ui.validation.name_required'),
            'name.max' => __('ui.validation.name_max'),
            'email.required' => __('ui.validation.email_required'),
            'email.email' => __('ui.validation.email_invalid'),
            'email.unique' => __('ui.validation.email_unique'),
            'nim_nip.max' => __('ui.validation.nim_nip_max'),
            'program_studi_id.required' => __('ui.validation.program_studi_required'),
            'program_studi_id.exists' => __('ui.validation.program_studi_invalid'),
            'password.required' => __('ui.validation.password_required'),
            'password.confirmed' => __('ui.validation.password_confirmed'),
            'password.min' => __('ui.validation.password_min'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('ui.auth.full_name'),
            'email' => __('ui.auth.email'),
            'nim_nip' => 'NIM/NIP',
            'program_studi_id' => __('ui.common.program_studi'),
            'password' => __('ui.auth.password'),
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => mb_strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }
}
