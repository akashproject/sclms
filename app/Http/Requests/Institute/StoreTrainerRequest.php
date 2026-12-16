<?php

namespace App\Http\Requests\Institute;

class StoreTrainerRequest extends TrainerRequest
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
