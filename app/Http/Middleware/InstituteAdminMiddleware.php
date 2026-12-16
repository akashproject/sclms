<?php

namespace App\Http\Middleware;

use App\Models\Institute;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        if (! $user) {
            return redirect()->route('login');
        }

        // Allow super-admin and admin full access across all institutes
        if ($this->isSuperAdminOrAdmin($user)) {
            return $next($request);
        }

        // Must have institute_id or institute-admin role
        if (is_null($user->institute_id) && method_exists($user, 'hasRole') && ! $user->hasRole('institute-admin')) {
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

    /**
     * Determine if the user is a super-admin or admin.
     */
    protected function isSuperAdminOrAdmin($user): bool
    {
        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isSuperAdminOrAdmin')) {
            return $user->isSuperAdminOrAdmin();
        }

        if (method_exists($user, 'hasRole') && ($user->hasRole('super-admin') || $user->hasRole('superadmin') || $user->hasRole('admin'))) {
            return true;
        }

        return DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $user->id)
            ->whereIn('roles.name', ['super-admin', 'superadmin', 'admin'])
            ->exists();
    }
}
