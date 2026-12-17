<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilePasswordRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Institute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's own profile management page.
     */
    public function index(Request $request): View
    {
        $user = $this->resolveAuthorizedUser($request);
        $user->load(['institute', 'trainer.center', 'student', 'teacher']);

        $subdomain = $this->resolveSubdomainSlug($request);
        $layoutView = $this->resolveLayoutView($user, $subdomain);

        $profileUpdateRoute = $subdomain !== null
            ? route('institute-profile.update', ['institute' => $subdomain])
            : route('my-profile.update');

        $passwordUpdateRoute = $subdomain !== null
            ? route('institute-profile.password', ['institute' => $subdomain])
            : route('my-profile.password');

        $roleLabel = implode(', ', $user->assignedRoleLabels());

        return view('profile.edit', [
            'user' => $user,
            'layoutView' => $layoutView,
            'profileUpdateRoute' => $profileUpdateRoute,
            'passwordUpdateRoute' => $passwordUpdateRoute,
            'dashboardBackUrl' => $user->dashboardUrl(),
            'roleLabel' => $roleLabel,
            'hasPassword' => ! empty($user->password),
        ]);
    }

    /**
     * Update the authenticated user's own information and linked role profile.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $this->resolveAuthorizedUser($request);
        $validated = $request->validated();

        $uploadedPath = null;
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            if ($file instanceof UploadedFile) {
                $this->deleteOldPublicFile($user->featured_image);
                $uploadedPath = '/storage/'.$file->store('profiles', 'public');
            }
        }

        DB::transaction(function () use ($user, $validated, $uploadedPath): void {
            $userUpdates = [
                'name' => (string) $validated['name'],
                'email' => (string) $validated['email'],
                'mobile' => (string) $validated['mobile'],
            ];

            if ($uploadedPath !== null) {
                $userUpdates['featured_image'] = $uploadedPath;
            }

            if ($user->email !== (string) $validated['email']) {
                $user->email_verified_at = null;
            }

            $user->fill($userUpdates);
            $user->save();

            $this->syncLinkedProfiles($user, $validated, $uploadedPath);
        });

        return redirect()->to($this->resolveProfileRedirectUrl($request))
            ->with('success', 'Your profile information has been updated.');
    }

    /**
     * Update the authenticated user's own password.
     */
    public function updatePassword(ProfilePasswordRequest $request): RedirectResponse
    {
        $user = $this->resolveAuthorizedUser($request);
        $validated = $request->validated();

        $user->update([
            'password' => Hash::make((string) $validated['password']),
        ]);

        return redirect()->to($this->resolveProfileRedirectUrl($request))
            ->with('success', 'Your password has been updated.');
    }

    /**
     * Sync updates to the user's linked Trainer, Student, or Teacher profile if present.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncLinkedProfiles(User $user, array $validated, ?string $uploadedPath): void
    {
        $user->loadMissing(['trainer', 'student', 'teacher']);

        if ($user->trainer !== null) {
            $trainerData = [
                'name' => (string) $validated['name'],
                'email' => (string) $validated['email'],
                'mobile' => (string) $validated['mobile'],
                'designation' => $validated['designation'] ?? $user->trainer->designation,
                'specialization' => $validated['specialization'] ?? $user->trainer->specialization,
                'qualification' => $validated['qualification'] ?? $user->trainer->qualification,
                'experience' => $validated['experience'] ?? $user->trainer->experience,
                'bio' => $validated['bio'] ?? $user->trainer->bio,
                'address' => $validated['address'] ?? $user->trainer->address,
                'city' => $validated['city'] ?? $user->trainer->city,
                'state' => $validated['state'] ?? $user->trainer->state,
                'pincode' => $validated['pincode'] ?? $user->trainer->pincode,
            ];

            if ($uploadedPath !== null) {
                $trainerData['photo'] = $uploadedPath;
            }

            $user->trainer->update($trainerData);
        }

        if ($user->student !== null) {
            $fullName = trim((string) $validated['name']);
            $studentData = [
                'first_name' => Str::before($fullName, ' '),
                'last_name' => Str::contains($fullName, ' ') ? trim(Str::after($fullName, ' ')) : null,
                'email' => (string) $validated['email'],
                'phone' => (string) $validated['mobile'],
                'address' => $validated['address'] ?? $user->student->address,
                'city' => $validated['city'] ?? $user->student->city,
                'state' => $validated['state'] ?? $user->student->state,
                'pincode' => $validated['pincode'] ?? $user->student->pincode,
            ];

            if ($uploadedPath !== null) {
                $studentData['avator'] = $uploadedPath;
            }

            $user->student->update($studentData);
        }

        if ($user->teacher !== null) {
            $user->teacher->update([
                'phone' => (string) $validated['mobile'],
                'designation' => $validated['designation'] ?? $user->teacher->designation,
                'bio' => $validated['bio'] ?? $user->teacher->bio,
            ]);
        }
    }

    /**
     * Resolve and authorize the authenticated user for the current domain context.
     */
    private function resolveAuthorizedUser(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(403, 'Invalid access.');
        }

        $subdomain = $this->resolveSubdomainSlug($request);
        if ($subdomain !== null && ! $user->isSuperAdminOrAdmin()) {
            $user->loadMissing(['student', 'trainer']);
            $institute = Institute::where('subdomain', $subdomain)->first();
            $userInstituteId = $user->institute_id
                ?? ($user->student !== null ? $user->student->institute_id : null)
                ?? ($user->trainer !== null ? $user->trainer->institute_id : null);
            if ($institute === null || $userInstituteId === null || (string) $userInstituteId !== (string) $institute->id) {
                abort(403, 'Invalid access.');
            }
        }

        return $user;
    }

    /**
     * Extract current institute subdomain slug from route parameter or bound attribute, if on a tenant host.
     */
    private function resolveSubdomainSlug(Request $request): ?string
    {
        $routeInstitute = $request->route('institute');
        if ($routeInstitute instanceof Institute) {
            return $routeInstitute->subdomain;
        }
        if (is_string($routeInstitute) && $routeInstitute !== '') {
            return $routeInstitute;
        }

        $boundInstitute = $request->attributes->get('institute');
        if ($boundInstitute instanceof Institute) {
            return $boundInstitute->subdomain;
        }

        return null;
    }

    /**
     * Choose the Blade layout appropriate for the authenticated user and host.
     */
    private function resolveLayoutView(User $user, ?string $subdomain): string
    {
        if ($user->isStudent()) {
            return 'layouts.main';
        }

        if ($subdomain !== null) {
            return 'institute.layouts.app';
        }

        if ($user->isSuperAdminOrAdmin()) {
            return 'administrator.layouts.app';
        }

        return 'layouts.main';
    }

    /**
     * Resolve the redirect URL back to the profile page on the same host.
     */
    private function resolveProfileRedirectUrl(Request $request): string
    {
        $subdomain = $this->resolveSubdomainSlug($request);

        return $subdomain !== null
            ? route('institute-profile', ['institute' => $subdomain])
            : route('my-profile');
    }

    /**
     * Remove a previously stored local public disk profile image when replaced.
     */
    private function deleteOldPublicFile(?string $publicPath): void
    {
        if (! empty($publicPath) && str_starts_with($publicPath, '/storage/profiles/')) {
            Storage::disk('public')->delete(substr($publicPath, 9));
        }
    }
}
