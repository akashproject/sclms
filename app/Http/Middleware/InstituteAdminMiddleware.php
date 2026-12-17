<?php

namespace App\Http\Middleware;

use App\Models\Institute;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InstituteAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        // Allow super-admin and admin full access across all institutes
        if ($user->isSuperAdminOrAdmin()) {
            return $next($request);
        }

        // Students cannot access institute administration routes
        if ($user->isStudent() && ! $user->hasRole('institute-admin')) {
            abort(403, 'Invalid access.');
        }

        // Must have institute_id or institute-admin role
        if (is_null($user->institute_id) && ! $user->hasRole('institute-admin')) {
            abort(403, 'Invalid access.');
        }

        // Validate user institute_id matches requested institute
        $instituteParam = $request->route('institute');

        if ($instituteParam) {
            $institute = $instituteParam instanceof Institute
                ? $instituteParam
                : Institute::where('subdomain', $instituteParam)->first();

            if (! $institute || (string) $user->institute_id !== (string) $institute->id) {
                abort(403, 'Invalid access.');
            }
        }

        return $next($request);
    }
}
