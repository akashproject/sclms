<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Requests\Institute\StoreTrainerRequest;
use App\Http\Requests\Institute\UpdateTrainerRequest;
use App\Models\Center;
use App\Models\Institute;
use App\Models\State;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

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

        $query = Trainer::forInstitute($instituteId)->with('center');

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
        $payload = $this->buildTrainerPayload($request->validated(), $instituteId, $request->file('photo'));

        Trainer::create($payload);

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
        $payload = $this->buildTrainerPayload($validated, $instituteId, $request->file('photo'), $trainer);

        $trainer->update($payload);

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
        $trainer->delete();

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
        $trainer->restore();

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

        Trainer::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->restore();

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
