<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Institute\Concerns\ResolvesInstituteContext;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Requests\Institute\StoreModuleRequest;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseController extends Controller
{
    use ResolvesInstituteContext;

    /**
     * Display a listing of courses, serving the frontend grid view to students
     * and the management table view to institute staff and administrators.
     */
    public function index(Request $request, ?Institute $institute = null): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $targetInstitute = $institute ?? $request->attributes->get('institute');
        if (! $targetInstitute instanceof Institute) {
            $routeInstitute = $request->route('institute');
            if ($routeInstitute instanceof Institute) {
                $targetInstitute = $routeInstitute;
            } elseif (is_string($routeInstitute) && $routeInstitute !== '') {
                $targetInstitute = Institute::where('subdomain', $routeInstitute)->first();
            }
        }

        if (! $user->isSuperAdminOrAdmin()) {
            if (! $targetInstitute instanceof Institute || ! $user->belongsToInstitute($targetInstitute)) {
                abort(403, 'Invalid access.');
            }
        }

        if ($user->isStudent() && ! $user->isInstituteAdmin() && ! $user->isSuperAdminOrAdmin()) {
            return app(StudentCourseController::class)->index($request, $targetInstitute);
        }

        $instituteId = $targetInstitute instanceof Institute
            ? (int) $targetInstitute->id
            : $this->requireInstituteId($request);
        $subdomainParam = $targetInstitute instanceof Institute && ! empty($targetInstitute->subdomain)
            ? $targetInstitute->subdomain
            : $this->resolveSubdomain($request);
        $search = $request->input('search');
        $status = $request->input('status');
        $courseType = $request->input('course_type');

        $query = Course::where('institute_id', $instituteId)
            ->with([
                'teacher.user',
                'institute',
                'modules' => fn ($moduleQuery) => $moduleQuery->withCount('chapters'),
            ])
            ->withCount('modules');

        if (! empty($search) && is_string($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if (! empty($status) && in_array($status, ['draft', 'published'], true)) {
            $query->where('status', $status);
        }

        if (! empty($courseType) && in_array($courseType, [Course::TYPE_SINGLE_MODULE, Course::TYPE_MULTI_MODULE], true)) {
            $query->where('course_type', $courseType);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return view('institute.courses.index', compact('courses', 'subdomainParam'));
    }

    /**
     * Show form to add a new course for the institute.
     */
    public function add(Request $request): View
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        $institute = Institute::find($instituteId);
        $teachers = Teacher::where('institute_id', $instituteId)->with('user')->get();
        $modules = Module::forInstitute($instituteId)->active()->withCount('chapters')->orderBy('title')->get();

        return view('institute.courses.add', compact('subdomainParam', 'institute', 'teachers', 'modules'));
    }

    /**
     * Store a newly created course.
     */
    public function create(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'course_type' => ['nullable', Rule::in([Course::TYPE_SINGLE_MODULE, Course::TYPE_MULTI_MODULE])],
            'single_module_id' => [
                'nullable',
                'integer',
                Rule::exists('modules', 'id')->where(fn ($query) => $query->where('institute_id', $instituteId)->whereNull('deleted_at')),
            ],
            'module_ids' => ['nullable', 'array'],
            'module_ids.*' => [
                'integer',
                Rule::exists('modules', 'id')->where(fn ($query) => $query->where('institute_id', $instituteId)->whereNull('deleted_at')),
            ],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'author' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('courses/featured', 'public');
            $featuredImagePath = '/storage/'.$path;
        }

        $bannerImagePath = null;
        if ($request->hasFile('banner_image')) {
            $path = $request->file('banner_image')->store('courses/banners', 'public');
            $bannerImagePath = '/storage/'.$path;
        }

        [$authorType, $authorId, $teacherId, $authorName] = $this->parseAuthor($request->input('author'));
        $slug = ! empty($validated['slug']) ? Str::slug((string) $validated['slug']) : Str::slug((string) $validated['title']);
        $courseType = (string) ($validated['course_type'] ?? Course::TYPE_MULTI_MODULE);

        DB::transaction(function () use (
            $validated,
            $request,
            $instituteId,
            $slug,
            $courseType,
            $featuredImagePath,
            $bannerImagePath,
            $authorType,
            $authorId,
            $teacherId,
            $authorName
        ): void {
            $course = Course::create([
                'institute_id' => $instituteId,
                'code' => $validated['code'] ?? null,
                'course_type' => $courseType,
                'title' => (string) $validated['title'],
                'slug' => $slug,
                'excerpt' => $validated['excerpt'] ?? null,
                'description' => $validated['description'] ?? null,
                'featured_image' => $featuredImagePath,
                'banner_image' => $bannerImagePath,
                'cover_image' => $featuredImagePath,
                'teacher_id' => $teacherId,
                'author_type' => $authorType,
                'author_id' => $authorId,
                'author_name' => $authorName,
                'price' => $validated['price'] ?? 0,
                'status' => (string) $validated['status'],
            ]);

            if ($courseType === Course::TYPE_SINGLE_MODULE) {
                $singleModuleId = $request->filled('single_module_id') ? $request->integer('single_module_id') : null;
                if ($singleModuleId !== null) {
                    $course->modules()->sync([$singleModuleId => ['order' => 1]]);
                } else {
                    $module = Module::create([
                        'institute_id' => $instituteId,
                        'code' => $course->code,
                        'title' => $course->title,
                        'slug' => $course->slug,
                        'description' => $course->excerpt,
                        'status' => 'active',
                        'standalone_course_id' => $course->id,
                    ]);
                    $course->modules()->sync([$module->id => ['order' => 1]]);
                }
            } elseif (! empty($validated['module_ids']) && is_array($validated['module_ids'])) {
                $course->modules()->sync($this->buildOrderedModuleSyncPayload($validated['module_ids']));
            }
        });

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display course details edit form and structured modules/chapters curriculum tab.
     */
    public function show(Request $request, mixed $institute, ?string $uuid = null): View
    {
        
        $targetUuid = $uuid ?: (string) $request->route('uuid');
        $instituteId = $this->requireInstituteId($request);

        $course = $this->findInstituteCourse($targetUuid, $instituteId);
        $course->load([
            'modules' => function ($query) {
                $query->with([
                    'chapters' => fn ($chapterQuery) => $chapterQuery->orderBy('order')->orderBy('id'),
                ])->orderByPivot('order');
            },
        ]);

        $subdomainParam = $this->resolveSubdomain($request);
        $instituteModel = Institute::find($instituteId);
        $teachers = Teacher::where('institute_id', $instituteId)->with('user')->get();
        $availableModules = Module::forInstitute($instituteId)->withCount('chapters')->orderBy('title')->get();

        return view('institute.courses.show', [
            'course' => $course,
            'subdomainParam' => $subdomainParam,
            'institute' => $instituteModel,
            'teachers' => $teachers,
            'availableModules' => $availableModules,
        ]);
    }

    /**
     * Update an existing course.
     */
    public function update(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        $validated = $request->validate([
            'uuid' => ['required', 'string', 'exists:courses,uuid'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'course_type' => ['nullable', Rule::in([Course::TYPE_SINGLE_MODULE, Course::TYPE_MULTI_MODULE])],
            'single_module_id' => [
                'nullable',
                'integer',
                Rule::exists('modules', 'id')->where(fn ($query) => $query->where('institute_id', $instituteId)->whereNull('deleted_at')),
            ],
            'module_ids' => ['nullable', 'array'],
            'module_ids.*' => [
                'integer',
                Rule::exists('modules', 'id')->where(fn ($query) => $query->where('institute_id', $instituteId)->whereNull('deleted_at')),
            ],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'author' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
        ]);

        $course = $this->findInstituteCourse((string) $validated['uuid'], $instituteId);
        $courseType = (string) ($validated['course_type'] ?? $course->course_type);
        $singleModuleId = $request->filled('single_module_id') ? $request->integer('single_module_id') : null;

        if ($courseType === Course::TYPE_SINGLE_MODULE && $singleModuleId === null && $course->modules()->count() > 1) {
            throw ValidationException::withMessages([
                'course_type' => 'A single-module course can contain only one module. Select a single module or detach extra modules first.',
            ]);
        }

        $slug = ! empty($validated['slug']) ? Str::slug((string) $validated['slug']) : Str::slug((string) $validated['title']);

        $data = [
            'code' => $validated['code'] ?? null,
            'course_type' => $courseType,
            'title' => (string) $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? 0,
            'status' => (string) $validated['status'],
        ];

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('courses/featured', 'public');
            $data['featured_image'] = '/storage/'.$path;
            $data['cover_image'] = $data['featured_image'];
        }

        if ($request->hasFile('banner_image')) {
            $path = $request->file('banner_image')->store('courses/banners', 'public');
            $data['banner_image'] = '/storage/'.$path;
        }

        if ($request->has('author')) {
            [$authorType, $authorId, $teacherId, $authorName] = $this->parseAuthor($request->input('author'));
            $data['author_type'] = $authorType;
            $data['author_id'] = $authorId;
            $data['teacher_id'] = $teacherId;
            $data['author_name'] = $authorName;
        }

        DB::transaction(function () use ($course, $data, $courseType, $singleModuleId, $request, $validated): void {
            $course->update($data);

            if ($courseType === Course::TYPE_SINGLE_MODULE && $singleModuleId !== null) {
                $course->modules()->sync([$singleModuleId => ['order' => 1]]);
            } elseif ($courseType === Course::TYPE_MULTI_MODULE && $request->boolean('sync_modules')) {
                $moduleIds = is_array($validated['module_ids'] ?? null) ? $validated['module_ids'] : [];
                $course->modules()->sync($this->buildOrderedModuleSyncPayload($moduleIds));
            }
        });

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Attach an existing institute module to this course.
     */
    public function attachModule(Request $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $course = $this->findInstituteCourse($uuid ?: (string) $request->route('uuid'), $instituteId);

        $validated = $request->validate([
            'module_id' => [
                'required',
                'integer',
                Rule::exists('modules', 'id')->where(fn ($query) => $query->where('institute_id', $instituteId)->whereNull('deleted_at')),
            ],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $moduleId = (int) $validated['module_id'];

        if ($course->isSingleModule() && $course->modules()->where('modules.id', '!=', $moduleId)->exists()) {
            throw ValidationException::withMessages([
                'module_id' => 'A single-module course can contain only one module. Switch course type to Multi-Module to attach additional modules.',
            ]);
        }

        $nextOrder = isset($validated['order'])
            ? (int) $validated['order']
            : ((int) ($course->courseModules()->max('order') ?? 0)) + 1;

        $course->modules()->syncWithoutDetaching([$moduleId => ['order' => $nextOrder]]);

        return redirect()
            ->route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum'])
            ->with('success', 'Module attached to course successfully.');
    }

    /**
     * Create a new module and attach it directly to this course.
     */
    public function storeCourseModule(StoreModuleRequest $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $course = $this->findInstituteCourse($uuid ?: (string) $request->route('uuid'), $instituteId);

        if ($course->isSingleModule() && $course->modules()->exists()) {
            throw ValidationException::withMessages([
                'title' => 'A single-module course can contain only one module.',
            ]);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($course, $validated, $instituteId): void {
            $title = (string) $validated['title'];
            $rawSlug = isset($validated['slug']) ? (string) $validated['slug'] : '';
            $slug = $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title);

            $standaloneCourse = Course::create([
                'institute_id' => $instituteId,
                'code' => $validated['code'] ?? null,
                'course_type' => Course::TYPE_SINGLE_MODULE,
                'title' => $title,
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['standalone_price'] ?? 0,
                'status' => $validated['status'] === 'active'
                    ? ($validated['standalone_status'] ?? 'published')
                    : 'draft',
            ]);

            $module = Module::create([
                'institute_id' => $instituteId,
                'code' => $validated['code'] ?? null,
                'title' => $title,
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'standalone_course_id' => $standaloneCourse->id,
            ]);

            $standaloneCourse->modules()->sync([$module->id => ['order' => 1]]);

            $nextOrder = ((int) ($course->courseModules()->max('order') ?? 0)) + 1;
            $course->modules()->attach($module->id, ['order' => $nextOrder]);
        });

        return redirect()
            ->route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum'])
            ->with('success', 'Module created and added to course successfully.');
    }

    /**
     * Update ordering of an attached module within a course.
     */
    public function updateModuleOrder(Request $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $course = $this->findInstituteCourse($uuid ?: (string) $request->route('uuid'), $instituteId);

        $validated = $request->validate([
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $course->modules()->updateExistingPivot((int) $validated['module_id'], ['order' => (int) $validated['order']]);

        return redirect()
            ->route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum'])
            ->with('success', 'Module order updated.');
    }

    /**
     * Detach a module from this course without deleting the reusable module.
     */
    public function detachModule(Request $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $course = $this->findInstituteCourse($uuid ?: (string) $request->route('uuid'), $instituteId);

        $validated = $request->validate([
            'module_id' => ['required', 'integer'],
        ]);

        $course->modules()->detach((int) $validated['module_id']);

        return redirect()
            ->route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum'])
            ->with('success', 'Module detached from course.');
    }

    /**
     * Soft delete a course.
     */
    public function delete(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:courses,uuid'],
        ]);

        $course = $this->findInstituteCourse((string) $request->input('uuid'), $instituteId);
        $course->delete();

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Display soft-deleted courses.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $trashedCourses = Course::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->latest()
            ->paginate(10);

        return view('institute.courses.trash', compact('trashedCourses', 'subdomainParam'));
    }

    /**
     * Restore soft-deleted course.
     */
    public function restore(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:courses,uuid'],
        ]);

        $course = $this->findInstituteCourse((string) $request->input('uuid'), $instituteId, true);
        $course->restore();

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course restored successfully.');
    }

    /**
     * Restore all soft-deleted courses.
     */
    public function restoreAll(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->requireInstituteId($request);

        Course::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->restore();

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'All courses restored successfully.');
    }

    /**
     * Locate a course scoped strictly to the institute.
     */
    private function findInstituteCourse(string $uuid, int $instituteId, bool $onlyTrashed = false): Course
    {
        $query = $onlyTrashed ? Course::onlyTrashed() : Course::query();

        return $query->where('uuid', $uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();
    }

    /**
     * Convert ordered list of module IDs into pivot sync attributes.
     *
     * @param  array<int, int|string>  $moduleIds
     * @return array<int, array{order: int}>
     */
    private function buildOrderedModuleSyncPayload(array $moduleIds): array
    {
        $syncData = [];
        $position = 1;

        foreach (array_unique(array_map('intval', $moduleIds)) as $moduleId) {
            if ($moduleId > 0) {
                $syncData[$moduleId] = ['order' => $position++];
            }
        }

        return $syncData;
    }

    /**
     * Parse author selection into type, id, teacher_id, and name.
     *
     * @return array{0: string|null, 1: int|null, 2: int|null, 3: string|null}
     */
    protected function parseAuthor(?string $authorInput): array
    {
        $authorType = null;
        $authorId = null;
        $teacherId = null;
        $authorName = null;

        if (! empty($authorInput)) {
            if (str_starts_with($authorInput, 'institute:')) {
                $id = (int) substr($authorInput, 10);
                $inst = Institute::find($id);
                if ($inst !== null) {
                    $authorType = 'institute';
                    $authorId = $inst->id;
                    $authorName = $inst->name;
                }
            } elseif (str_starts_with($authorInput, 'teacher:')) {
                $id = (int) substr($authorInput, 8);
                $teacher = Teacher::with('user')->find($id);
                if ($teacher !== null) {
                    $authorType = 'teacher';
                    $authorId = $teacher->id;
                    $teacherId = $teacher->id;
                    $authorName = $teacher->user->name ?? 'Teacher';
                }
            }
        }

        return [$authorType, $authorId, $teacherId, $authorName];
    }
}
