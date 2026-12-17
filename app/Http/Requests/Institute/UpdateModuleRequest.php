<?php

namespace App\Http\Requests\Institute;

use App\Models\Module;

class UpdateModuleRequest extends ModuleRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $instituteId = $this->resolveInstituteId();
        $moduleId = Module::query()
            ->where('uuid', (string) $this->input('uuid'))
            ->where('institute_id', $instituteId)
            ->value('id');

        return array_merge(
            [
                'uuid' => ['required', 'string', 'exists:modules,uuid'],
            ],
            $this->sharedRules($moduleId !== null ? (int) $moduleId : null)
        );
    }
}
