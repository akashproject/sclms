<?php

namespace App\Http\Responses;

use App\Models\Institute;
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
     * @return Response
     */
    public function toResponse($request)
    {
        $user = Auth::user();

        // 1. Spatie Permission role checks (or custom hasRole method)
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole(['superadmin', 'super-admin'])) {
                return redirect()->intended('/dashboard');
            }

            if ($user->hasRole(['institute', 'institute-admin'])) {
                return redirect()->intended('/superadmin/dashboard');
            }

            if ($user->hasRole('teacher')) {
                return redirect()->intended('/teacher/dashboard');
            }

            if ($user->hasRole('student')) {
                return redirect()->intended('/student/dashboard');
            }

            if ($user->hasRole('trainer') && $user->institute_id && $user->institute) {
                return redirect()->intended(route('institute-dashboard', ['institute' => $user->institute->subdomain]));
            }
        }

        // 2. Column-based role checks ($user->role)
        switch ($user->role ?? null) {
            case 'superadmin':
            case 'super-admin':
            case 'institute':
                return redirect()->intended('/institutes/'.$user->institute->subdomain);
            case 'teacher':
                return redirect()->intended('/teacher/dashboard');
            case 'student':
                return redirect()->intended('/student/dashboard');
        }

        // Default fallback redirect if institute_id exists or role is undefined
        if ($user->institute_id) {
            $institute = Institute::find($user->institute_id);
            if ($institute && isset($institute->subdomain)) {
                return redirect()->intended('/institutes/'.$institute->subdomain);
            }
        }

        return redirect()->intended('/dashboard');
    }
}
