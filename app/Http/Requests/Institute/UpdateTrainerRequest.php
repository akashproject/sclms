<?php

namespace App\Http\Requests\Institute;

use App\Models\Trainer;

class UpdateTrainerRequest extends TrainerRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $instituteId = $this->resolveInstituteId();
        $trainerId = Trainer::query()
            ->where('uuid', (string) $this->input('uuid'))
            ->where('institute_id', $instituteId)
            ->value('id');

        return array_merge(
            [
                'uuid' => ['required', 'string', 'exists:trainers,uuid'],
            ],
            $this->sharedRules($trainerId !== null ? (int) $trainerId : null)
        );
    }
}
