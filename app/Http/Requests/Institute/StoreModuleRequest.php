<?php

namespace App\Http\Requests\Institute;

class StoreModuleRequest extends ModuleRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->sharedRules();
    }
}
