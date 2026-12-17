<?php

namespace App\Http\Requests\Institute;

use App\Http\Requests\Institute\Concerns\ResolvesRequestInstitute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ModuleRequest extends FormRequest
{
    use ResolvesRequestInstitute;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Shared validation rules for creating and updating modules.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function sharedRules(?int $ignoreModuleId = null): array
    {
        $instituteId = $this->resolveInstituteId();

        $codeUnique = Rule::unique('modules', 'code')
            ->where(fn ($query) => $query->where('institute_id', $instituteId));

        if ($ignoreModuleId !== null) {
            $codeUnique->ignore($ignoreModuleId);
        }

        return [
            'code' => ['nullable', 'string', 'max:50', $codeUnique],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'standalone_price' => ['nullable', 'numeric', 'min:0'],
            'standalone_status' => ['nullable', Rule::in(['draft', 'published'])],
        ];
    }
}
