<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Requests\Institute\StoreTrainerRequest;
use App\Http\Requests\Institute\UpdateTrainerRequest;
use App\Models\Center;
use App\Models\Institute;
use App\Models\State;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class TrainerController extends Controller
{
    /**
     * Display a listing of trainers for the current institute.
     */
    public function index(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $search = $request->input('search');
        $status = $request->input('status');
        $centerFilter = $request->input('center_id');

        $query = Trainer::forInstitute($instituteId)->with(['center', 'user']);

        if (! empty($search) && is_string($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('specialization', 'like', "%{$search}%")
                    ->orWhereHas('center', function ($centerQuery) use ($search) {
                        $centerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($status) && in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        if ($centerFilter === 'unassigned') {
            $query->whereNull('center_id');
        } elseif (! empty($centerFilter) && is_numeric($centerFilter)) {
            $query->forCenter((int) $centerFilter);
        }

        $trainers = $query->latest()->paginate(10)->withQueryString();
        $centers = Center::where('institute_id', $instituteId)->orderBy('name')->get(['id', 'name', 'code', 'status']);

        $stats = [
            'total' => Trainer::forInstitute($instituteId)->count(),
            'active' => Trainer::forInstitute($instituteId)->active()->count(),
            'inactive' => Trainer::forInstitute($instituteId)->where('status', 'inactive')->count(),
            'trashed' => Trainer::onlyTrashed()->where('institute_id', $instituteId)->count(),
        ];

        return view('institute.trainers.index', compact('trainers', 'centers', 'stats', 'subdomainParam'));
    }

    /**
     * Show the form for creating a new trainer inside the institute.
     */
    public function add(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $centers = Center::where('institute_id', $instituteId)->orderBy('name')->get(['id', 'name', 'code', 'status']);
        $states = State::where('status', 1)->orderBy('name', 'asc')->get();
        $selectedCenterId = $request->filled('center_id') ? $request->integer('center_id') : null;

        return view('institute.trainers.add', compact('subdomainParam', 'centers', 'states', 'selectedCenterId'));
    }

    /**
     * Store a newly created trainer in storage.
     */
    public function create(StoreTrainerRequest $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $validated = $request->validated();
        $payload = $this->buildTrainerPayload($validated, $instituteId, $request->file('photo'));

        DB::transaction(function () use ($validated, $payload, $instituteId): void {
            $photoPath = isset($payload['photo']) ? (string) $payload['photo'] : null;
            $user = $this->syncLoginAccount(null, $validated, $instituteId, $photoPath);

            $payload['user_id'] = $user?->id;
            $payload['login_enabled'] = (bool) ($validated['enable_login'] ?? false);

            Trainer::create($payload);
        });

        return redirect()->route('institute-trainers', ['institute' => $subdomainParam])
            ->with('success', 'Trainer created successfully.');
    }

    /**
     * Show the form for editing the specified trainer.
     */
    public function show(Request $request, mixed $institute, ?string $uuid = null): View
    {
        $instituteId = $this->requireInstituteId($request);
        $targetUuid = $uuid ?: (string) $request->route('uuid');
        $trainer = $this->findInstituteTrainer($targetUuid, $instituteId);
        $trainer->load('user');

        $subdomainParam = $this->resolveSubdomain($request);
        $centers = Center::where('institute_id', $instituteId)->orderBy('name')->get(['id', 'name', 'code', 'status']);
        $states = State::where('status', 1)->orderBy('name', 'asc')->get();

        return view('institute.trainers.show', compact('trainer', 'subdomainParam', 'centers', 'states'));
    }

    /**
     * Update the specified trainer in storage.
     */
    public function update(UpdateTrainerRequest $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $validated = $request->validated();

        $trainer = $this->findInstituteTrainer((string) $validated['uuid'], $instituteId);
        $trainer->load('user');
        $payload = $this->buildTrainerPayload($validated, $instituteId, $request->file('photo'), $trainer);

        DB::transaction(function () use ($trainer, $validated, $payload, $instituteId): void {
            $photoPath = isset($payload['photo']) ? (string) $payload['photo'] : $trainer->photo;
            $user = $this->syncLoginAccount($trainer->user, $validated, $instituteId, $photoPath);

            $payload['user_id'] = $user?->id;
            $payload['login_enabled'] = (bool) ($validated['enable_login'] ?? false);

            $trainer->update($payload);
        });

        return redirect()->route('institute-trainers', ['institute' => $subdomainParam])
            ->with('success', 'Trainer updated successfully.');
    }

    /**
     * Soft delete the specified trainer.
     */
    public function delete(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:trainers,uuid'],
        ]);

        $trainer = $this->findInstituteTrainer((string) $request->input('uuid'), $instituteId);
        $trainer->load('user');

        DB::transaction(function () use ($trainer): void {
            if ($trainer->user !== null) {
                $trainer->user->update(['status' => '0']);
            }

            $trainer->delete();
        });

        return redirect()->route('institute-trainers', ['institute' => $subdomainParam])
            ->with('success', 'Trainer deleted successfully.');
    }

    /**
     * Display a listing of soft-deleted trainers for the institute.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $trashedTrainers = Trainer::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->with('center')
            ->latest()
            ->paginate(10);

        return view('institute.trainers.trash', compact('trashedTrainers', 'subdomainParam'));
    }

    /**
     * Restore a soft-deleted trainer.
     */
    public function restore(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:trainers,uuid'],
        ]);

        $trainer = $this->findInstituteTrainer((string) $request->input('uuid'), $instituteId, true);
        $trainer->load('user');

        DB::transaction(function () use ($trainer): void {
            $trainer->restore();

            if ($trainer->login_enabled && $trainer->status === 'active' && $trainer->user !== null) {
                $trainer->user->update(['status' => '1']);
            }
        });

        return redirect()->route('institute-trash-trainers', ['institute' => $subdomainParam])
            ->with('success', 'Trainer restored successfully.');
    }

    /**
     * Restore all soft-deleted trainers for the institute.
     */
    public function restoreAll(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        DB::transaction(function () use ($instituteId): void {
            $trashed = Trainer::onlyTrashed()
                ->where('institute_id', $instituteId)
                ->with('user')
                ->get();

            foreach ($trashed as $trainer) {
                $trainer->restore();

                if ($trainer->login_enabled && $trainer->status === 'active' && $trainer->user !== null) {
                    $trainer->user->update(['status' => '1']);
                }
            }
        });

        return redirect()->route('institute-trash-trainers', ['institute' => $subdomainParam])
            ->with('success', 'All trainers restored successfully.');
    }

    /**
     * Locate a trainer scoped strictly to the given institute.
     */
    private function findInstituteTrainer(string $uuid, int $instituteId, bool $onlyTrashed = false): Trainer
    {
        $query = $onlyTrashed ? Trainer::onlyTrashed() : Trainer::query();

        return $query->where('uuid', $uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();
    }

    /**
     * Create, update, activate, or deactivate the trainer's linked User login account.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncLoginAccount(?User $existingUser, array $validated, int $instituteId, ?string $photoPath): ?User
    {
        $enableLogin = (bool) ($validated['enable_login'] ?? false);

        if (! $enableLogin) {
            if ($existingUser !== null) {
                $existingUser->update(['status' => '0']);
            }

            return $existingUser;
        }

        $isActive = $validated['status'] === 'active';
        $userAttributes = [
            'name' => (string) $validated['name'],
            'email' => (string) $validated['email'],
            'mobile' => (string) $validated['mobile'],
            'institute_id' => $instituteId,
            'status' => $isActive ? '1' : '0',
        ];

        if (! empty($photoPath)) {
            $userAttributes['featured_image'] = $photoPath;
        }

        if (! empty($validated['password'])) {
            $userAttributes['password'] = Hash::make((string) $validated['password']);
        }

        if ($existingUser !== null) {
            $existingUser->update($userAttributes);
            $user = $existingUser;
        } else {
            $user = User::create($userAttributes);
        }

        $this->assignTrainerRole($user, $instituteId);

        return $user;
    }

    /**
     * Ensure the global 'trainer' role exists and assign it to the user within the institute team context.
     */
    private function assignTrainerRole(User $user, int $instituteId): void
    {
        $previousTeamId = function_exists('getPermissionsTeamId') ? getPermissionsTeamId() : null;

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId(null);
        }

        $trainerRole = Role::firstOrCreate([
            'name' => 'trainer',
            'guard_name' => 'web',
            'institute_id' => null,
        ]);

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId($instituteId);
        }

        if (! $user->hasRole('trainer')) {
            $user->assignRole($trainerRole);
        }

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId($previousTeamId);
        }
    }

    /**
     * Build sanitized trainer attributes including slug generation and optional photo upload.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildTrainerPayload(
        array $validated,
        int $instituteId,
        ?UploadedFile $photo = null,
        ?Trainer $existing = null
    ): array {
        $name = (string) $validated['name'];
        $rawSlug = isset($validated['slug']) ? (string) $validated['slug'] : '';
        $slug = $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($name);

        $payload = [
            'institute_id' => $instituteId,
            'center_id' => $validated['center_id'] ?? null,
            'code' => $validated['code'] ?? null,
            'name' => $name,
            'slug' => $slug,
            'email' => $validated['email'] ?? null,
            'mobile' => $validated['mobile'] ?? null,
            'designation' => $validated['designation'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'address' => $validated['address'] ?? null,
            'state' => $validated['state'] ?? null,
            'city' => $validated['city'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'status' => $validated['status'],
        ];

        if ($photo instanceof UploadedFile) {
            if ($existing !== null && ! empty($existing->photo) && str_starts_with($existing->photo, '/storage/')) {
                Storage::disk('public')->delete(substr($existing->photo, 9));
            }

            $storedPath = $photo->store('trainers/photos', 'public');
            $payload['photo'] = '/storage/'.$storedPath;
        }

        return $payload;
    }

    /**
     * Resolve and require the active institute ID for the request.
     */
    private function requireInstituteId(Request $request): int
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
    private function resolveSubdomain(Request $request): string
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
