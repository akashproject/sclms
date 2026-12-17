<?php

namespace App\Http\Requests\Institute;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class TrainerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Resolve the current institute ID from subdomain context or authenticated user.
     */
    protected function resolveInstituteId(): ?int
    {
        $user = $this->user();
        $userInstituteId = $user !== null ? $user->institute_id : null;

        $instituteId = $this->attributes->get('institute_id')
            ?? (app()->bound('institute_id') ? app('institute_id') : null)
            ?? $userInstituteId
            ?? config('app.institute_id');

        return $instituteId !== null ? (int) $instituteId : null;
    }

    /**
     * Shared validation rules for creating and updating institute trainers.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function sharedRules(?int $ignoreTrainerId = null, ?int $linkedUserId = null): array
    {
        $instituteId = $this->resolveInstituteId();
        $enableLogin = $this->boolean('enable_login');

        $codeUniqueRule = Rule::unique('trainers', 'code')
            ->where(fn ($query) => $query->where('institute_id', $instituteId));

        if ($ignoreTrainerId !== null) {
            $codeUniqueRule->ignore($ignoreTrainerId);
        }

        $emailRules = ['email', 'max:150'];
        $mobileRules = ['string', 'max:20'];
        $passwordRules = ['string', 'min:8', 'confirmed'];

        if ($enableLogin) {
            $emailUnique = Rule::unique('users', 'email');
            $mobileUnique = Rule::unique('users', 'mobile');

            if ($linkedUserId !== null) {
                $emailUnique->ignore($linkedUserId);
                $mobileUnique->ignore($linkedUserId);
            }

            array_unshift($emailRules, 'required');
            $emailRules[] = $emailUnique;

            array_unshift($mobileRules, 'required');
            $mobileRules[] = $mobileUnique;

            array_unshift($passwordRules, $linkedUserId === null ? 'required' : 'nullable');
        } else {
            array_unshift($emailRules, 'nullable');
            array_unshift($mobileRules, 'nullable');
            array_unshift($passwordRules, 'nullable');
        }

        return [
            'center_id' => [
                'nullable',
                'integer',
                Rule::exists('centers', 'id')->where(function ($query) use ($instituteId) {
                    $query->where('institute_id', $instituteId)->whereNull('deleted_at');
                }),
            ],
            'code' => ['nullable', 'string', 'max:50', $codeUniqueRule],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180'],
            'email' => $emailRules,
            'mobile' => $mobileRules,
            'designation' => ['nullable', 'string', 'max:100'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'experience' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'address' => ['nullable', 'string', 'max:500'],
            'state' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:50'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'enable_login' => ['nullable', 'boolean'],
            'password' => $passwordRules,
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'center_id.exists' => 'The selected center does not belong to this institute.',
            'code.unique' => 'This trainer code is already assigned within the institute.',
            'email.required' => 'Email address is required when trainer login is enabled.',
            'email.unique' => 'This email address is already registered to another user account.',
            'mobile.required' => 'Mobile number is required when trainer login is enabled.',
            'mobile.unique' => 'This mobile number is already registered to another user account.',
        ];
    }
}
