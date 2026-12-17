<?php

namespace App\Http\Requests\Institute\Concerns;

trait ResolvesRequestInstitute
{
    /**
     * Resolve the active institute ID from subdomain attributes or authenticated user.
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
}
