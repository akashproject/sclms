<?php

namespace App\Http\Controllers\Institute\Concerns;

use App\Models\Institute;
use Illuminate\Http\Request;

trait ResolvesInstituteContext
{
    /**
     * Resolve and require the active institute ID for the request.
     */
    protected function requireInstituteId(Request $request): int
    {
        $user = $request->user();
        $userInstituteId = $user !== null ? $user->institute_id : null;

        $instituteId = $request->attributes->get('institute_id')
            ?? (app()->bound('institute_id') ? app('institute_id') : null)
            ?? $userInstituteId
            ?? config('app.institute_id');

        if ($instituteId === null) {
            abort(404, 'Institute not found.');
        }

        return (int) $instituteId;
    }

    /**
     * Resolve the current institute subdomain slug for route generation.
     */
    protected function resolveSubdomain(Request $request): string
    {
        $user = $request->user();
        $userInstitute = $user !== null ? $user->institute : null;

        $currentInstitute = $request->attributes->get('institute')
            ?? (app()->bound('current_institute') ? app('current_institute') : null)
            ?? $userInstitute
            ?? config('institute.current');

        if ($currentInstitute instanceof Institute && ! empty($currentInstitute->subdomain)) {
            return $currentInstitute->subdomain;
        }

        $routeInstitute = $request->route('institute');
        if ($routeInstitute instanceof Institute && ! empty($routeInstitute->subdomain)) {
            return $routeInstitute->subdomain;
        }

        if (is_string($routeInstitute) && $routeInstitute !== '') {
            return $routeInstitute;
        }

        return 'default';
    }
}
