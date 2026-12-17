<?php

namespace App\Http\Responses;

use App\Models\Institute;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->intended('/dashboard');
        }

        if ($user->isSuperAdminOrAdmin()) {
            return redirect()->intended(route('admin-dashboard'));
        }

        $institute = $user->institute_id ? ($user->institute ?? Institute::find($user->institute_id)) : null;

        if ($user->isStudent() && ! $user->isInstituteAdmin()) {
            if ($institute instanceof Institute && ! empty($institute->subdomain)) {
                return redirect()->intended(route('institute-dashboard', ['institute' => $institute->subdomain]));
            }

            return redirect()->intended('/dashboard');
        }

        if ($user->hasRole('teacher')) {
            return redirect()->intended('/teacher/dashboard');
        }

        if ($user->hasRole('trainer') && $institute instanceof Institute && ! empty($institute->subdomain)) {
            return redirect()->intended(route('institute-dashboard', ['institute' => $institute->subdomain]));
        }

        if ($user->hasRole(['institute', 'institute-admin']) || $institute instanceof Institute) {
            $subdomain = $institute instanceof Institute && ! empty($institute->subdomain) ? $institute->subdomain : 'default';

            return redirect()->intended(route('institute-dashboard', ['institute' => $subdomain]));
        }

        return redirect()->intended('/dashboard');
    }
}
