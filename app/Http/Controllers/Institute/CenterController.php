<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CenterController extends Controller
{
    /**
     * Display a listing of centers.
     */
    public function index(Request $request): View
    {
        $instituteId = $this->resolveInstituteId($request);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Center::where('institute_id', $instituteId)->withCount('trainers');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%");
            });
        }

        if (! empty($status)) {
            $query->where('status', $status);
        }

        $centers = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Center::where('institute_id', $instituteId)->count(),
            'active' => Center::where('institute_id', $instituteId)->where('status', 'active')->count(),
            'inactive' => Center::where('institute_id', $instituteId)->where('status', 'inactive')->count(),
            'trashed' => Center::onlyTrashed()->where('institute_id', $instituteId)->count(),
        ];

        return view('institute.centers.index', compact('centers', 'stats'));
    }

    /**
     * Show form to add a new center.
     */
    public function add(Request $request): View
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $states = State::where('status', 1)->orderBy('name', 'asc')->get();

        return view('institute.centers.add', compact('subdomainParam', 'states'));
    }

    /**
     * Fetch cities by state ID or state Name.
     */
    public function getCities(Request $request): JsonResponse
    {
        $stateId = $request->input('state_id');
        $stateName = $request->input('state_name');

        $query = City::where('status', 1);

        if (! empty($stateId)) {
            $query->where('state_id', $stateId);
        } elseif (! empty($stateName)) {
            $query->whereHas('state', function ($q) use ($stateName) {
                $q->where('name', $stateName);
            });
        } else {
            return response()->json([]);
        }

        $cities = $query->orderBy('name', 'asc')->get(['id', 'name']);

        return response()->json($cities);
    }

    /**
     * Store a newly created center.
     */
    public function create(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20|unique:centers,code',
            'email' => 'nullable|email|max:100',
            'mobile' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'state' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:50',
            'pincode' => 'nullable|string|max:6',
            'status' => 'required|in:active,inactive',
        ]);

        Center::create([
            'institute_id' => $this->resolveInstituteId($request),
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'code' => $request->code,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'status' => $request->status,
        ]);

        return redirect()->route('institute-centers', ['institute' => $subdomainParam])
            ->with('success', 'Center created successfully.');
    }

    /**
     * Display center edit form.
     */
    public function show(Request $request, $institute, string $uuid): View
    {
        $center = Center::where('uuid', $uuid)
            ->where('institute_id', $this->resolveInstituteId($request))
            ->with(['trainers' => fn ($query) => $query->latest()])
            ->firstOrFail();

        $subdomainParam = $this->resolveSubdomain($request);
        $states = State::where('status', 1)->orderBy('name', 'asc')->get();

        return view('institute.centers.show', compact('center', 'subdomainParam', 'states'));
    }

    /**
     * Update center record.
     */
    public function update(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => 'required|exists:centers,uuid',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'mobile' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'state' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:50',
            'pincode' => 'nullable|string|max:6',
            'status' => 'required|in:active,inactive',
        ]);

        $center = Center::where('uuid', $request->uuid)
            ->where('institute_id', $this->resolveInstituteId($request))
            ->firstOrFail();

        $request->validate([
            'code' => 'unique:centers,code,'.$center->id,
        ]);

        $center->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'code' => $request->code,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'status' => $request->status,
        ]);

        return redirect()->route('institute-centers', ['institute' => $subdomainParam])
            ->with('success', 'Center updated successfully.');
    }

    /**
     * Soft delete center record.
     */
    public function delete(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => 'required|exists:centers,uuid',
        ]);

        $center = Center::where('uuid', $request->uuid)
            ->where('institute_id', $this->resolveInstituteId($request))
            ->firstOrFail();

        $center->delete();

        return redirect()->route('institute-centers', ['institute' => $subdomainParam])
            ->with('success', 'Center deleted successfully.');
    }

    /**
     * Display soft-deleted centers.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->resolveInstituteId($request);
        $trashedCenters = Center::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->latest()
            ->paginate(10);

        return view('institute.centers.trash', compact('trashedCenters'));
    }

    /**
     * Restore soft-deleted center.
     */
    public function restore(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => 'required|exists:centers,uuid',
        ]);

        $center = Center::onlyTrashed()
            ->where('uuid', $request->uuid)
            ->where('institute_id', $this->resolveInstituteId($request))
            ->firstOrFail();

        $center->restore();

        return redirect()->route('institute-trash-centers', ['institute' => $subdomainParam])
            ->with('success', 'Center restored successfully.');
    }

    /**
     * Restore all soft-deleted centers for institute.
     */
    public function restoreAll(Request $request): RedirectResponse
    {
        Center::onlyTrashed()
            ->where('institute_id', $this->resolveInstituteId($request))
            ->restore();

        $subdomainParam = $this->resolveSubdomain($request);

        return redirect()->route('institute-trash-centers', ['institute' => $subdomainParam])
            ->with('success', 'All centers restored successfully.');
    }

    private function resolveInstituteId(Request $request): ?int
    {
        return $request->instituteId() ?? $request->user()?->institute_id;
    }

    private function resolveSubdomain(Request $request): string
    {
        return $request->institute()?->subdomain
            ?? $request->user()?->institute?->subdomain
            ?? (is_object($request->route('institute')) ? $request->route('institute')->subdomain : $request->route('institute'))
            ?? 'default';
    }
}
