<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Institute\Concerns\ResolvesInstituteContext;
use App\Http\Requests\Institute\StoreModuleRequest;
use App\Http\Requests\Institute\UpdateModuleRequest;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModuleController extends Controller
{
    use ResolvesInstituteContext;

    /**
     * Display a listing of modules for the institute.
     */
    public function index(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Module::forInstitute($instituteId)
            ->with('standaloneCourse')
            ->withCount(['chapters', 'courses']);

        if (! empty($search) && is_string($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if (! empty($status) && in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $modules = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Module::forInstitute($instituteId)->count(),
            'active' => Module::forInstitute($instituteId)->active()->count(),
            'chapters' => Module::forInstitute($instituteId)->withCount('chapters')->get()->sum('chapters_count'),
            'trashed' => Module::onlyTrashed()->where('institute_id', $instituteId)->count(),
        ];

        return view('institute.modules.index', compact('modules', 'stats', 'subdomainParam'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function add(Request $request): View
    {
        $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        return view('institute.modules.add', compact('subdomainParam'));
    }

    /**
     * Store a newly created module (and optional standalone single-module course).
     */
    public function create(StoreModuleRequest $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $validated = $request->validated();

        $module = DB::transaction(function () use ($validated, $instituteId): Module {
            $module = Module::create($this->buildModulePayload($validated, $instituteId));
            $this->syncStandaloneCourse($module, $validated, $instituteId);

            return $module;
        });

        return redirect()
            ->route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid, 'tab' => 'chapters'])
            ->with('success', 'Module created successfully. You can now add PDF or Video chapters below.');
    }

    /**
     * Display module edit details and ordered PDF/Video chapters.
     */
    public function show(Request $request, mixed $institute, ?string $uuid = null): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $targetUuid = $uuid ?: (string) $request->route('uuid');

        $module = $this->findInstituteModule($targetUuid, $instituteId);
        $module->load([
            'chapters' => fn ($query) => $query->orderBy('order')->orderBy('id'),
            'courses',
            'standaloneCourse',
        ]);

        return view('institute.modules.show', compact('module', 'subdomainParam'));
    }

    /**
     * Update an existing module and its standalone course sync.
     */
    public function update(UpdateModuleRequest $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $validated = $request->validated();

        $module = $this->findInstituteModule((string) $validated['uuid'], $instituteId);
        $module->load('standaloneCourse');

        DB::transaction(function () use ($module, $validated, $instituteId): void {
            $module->update($this->buildModulePayload($validated, $instituteId));
            $this->syncStandaloneCourse($module, $validated, $instituteId);
        });

        return redirect()
            ->route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid])
            ->with('success', 'Module updated successfully.');
    }

    /**
     * Soft delete a module.
     */
    public function delete(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:modules,uuid'],
        ]);

        $module = $this->findInstituteModule((string) $request->input('uuid'), $instituteId);

        DB::transaction(function () use ($module): void {
            if ($module->standalone_course_id !== null) {
                Course::whereKey($module->standalone_course_id)->delete();
            }

            $module->delete();
        });

        return redirect()->route('institute-modules', ['institute' => $subdomainParam])
            ->with('success', 'Module deleted successfully.');
    }

    /**
     * Display soft-deleted modules.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $trashedModules = Module::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->latest()
            ->paginate(10);

        return view('institute.modules.trash', compact('trashedModules', 'subdomainParam'));
    }

    /**
     * Restore a soft-deleted module.
     */
    public function restore(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:modules,uuid'],
        ]);

        $module = $this->findInstituteModule((string) $request->input('uuid'), $instituteId, true);

        DB::transaction(function () use ($module): void {
            $module->restore();

            if ($module->standalone_course_id !== null) {
                Course::onlyTrashed()->whereKey($module->standalone_course_id)->restore();
            }
        });

        return redirect()->route('institute-trash-modules', ['institute' => $subdomainParam])
            ->with('success', 'Module restored successfully.');
    }

    /**
     * Restore all soft-deleted modules for the institute.
     */
    public function restoreAll(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        DB::transaction(function () use ($instituteId): void {
            $trashed = Module::onlyTrashed()->where('institute_id', $instituteId)->get();

            foreach ($trashed as $module) {
                $module->restore();

                if ($module->standalone_course_id !== null) {
                    Course::onlyTrashed()->whereKey($module->standalone_course_id)->restore();
                }
            }
        });

        return redirect()->route('institute-trash-modules', ['institute' => $subdomainParam])
            ->with('success', 'All modules restored successfully.');
    }

    /**
     * Locate a module scoped strictly to the institute.
     */
    private function findInstituteModule(string $uuid, int $instituteId, bool $onlyTrashed = false): Module
    {
        $query = $onlyTrashed ? Module::onlyTrashed() : Module::query();

        return $query->where('uuid', $uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();
    }

    /**
     * Build sanitized module attributes.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildModulePayload(array $validated, int $instituteId): array
    {
        $title = (string) $validated['title'];
        $rawSlug = isset($validated['slug']) ? (string) $validated['slug'] : '';

        return [
            'institute_id' => $instituteId,
            'code' => $validated['code'] ?? null,
            'title' => $title,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title),
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ];
    }

    /**
     * Always sync an active standalone single-module Course for every Module globally.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncStandaloneCourse(Module $module, array $validated, int $instituteId): void
    {
        $existingCourse = $module->standaloneCourse;
        $defaultPrice = $existingCourse !== null ? ($existingCourse->price ?? 0) : 0;
        $defaultStatus = $module->status === 'active'
            ? ($existingCourse !== null ? $existingCourse->status : 'published')
            : 'draft';

        $courseData = [
            'institute_id' => $instituteId,
            'code' => $module->code,
            'course_type' => Course::TYPE_SINGLE_MODULE,
            'title' => $module->title,
            'slug' => $module->slug ?: Str::slug($module->title),
            'description' => $module->description,
            'price' => $validated['standalone_price'] ?? $defaultPrice,
            'status' => $module->status === 'active'
                ? ($validated['standalone_status'] ?? $defaultStatus)
                : 'draft',
        ];

        if ($existingCourse !== null) {
            $existingCourse->update($courseData);
            $course = $existingCourse;
        } else {
            $course = Course::create($courseData);
            $module->update(['standalone_course_id' => $course->id]);
        }

        $course->modules()->sync([$module->id => ['order' => 1]]);
    }
}
