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
        $trainer = Trainer::query()
            ->where('uuid', (string) $this->input('uuid'))
            ->where('institute_id', $instituteId)
            ->first(['id', 'user_id']);

        return array_merge(
            [
                'uuid' => ['required', 'string', 'exists:trainers,uuid'],
            ],
            $this->sharedRules(
                $trainer !== null ? (int) $trainer->id : null,
                $trainer !== null && $trainer->user_id !== null ? (int) $trainer->user_id : null,
            )
        );
    }
}
