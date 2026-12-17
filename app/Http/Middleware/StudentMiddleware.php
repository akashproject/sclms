<?php

namespace App\Http\Middleware;

use App\Models\Institute;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request to a student portal route.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isSuperAdminOrAdmin()) {
            return $next($request);
        }

        if (! $user->isStudent() || $user->institute_id === null) {
            abort(403, 'Invalid access.');
        }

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
