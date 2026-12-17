<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules for updating the authenticated user's password.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();
        $hasPassword = $user !== null && ! empty($user->password);

        return [
            'current_password' => [
                Rule::requiredIf($hasPassword),
                'nullable',
                'string',
                ...($hasPassword ? ['current_password'] : []),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed', Password::defaults()],
        ];
    }
}
