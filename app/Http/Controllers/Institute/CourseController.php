<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of courses for the institute.
     */
    public function index(Request $request): View
    {
        $instituteId = $this->resolveInstituteId($request);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Course::where('institute_id', $instituteId)->with(['teacher.user', 'institute']);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if (! empty($status)) {
            $query->where('status', $status);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return view('institute.courses.index', compact('courses'));
    }

    /**
     * Show form to add a new course for the institute.
     */
    public function add(Request $request): View
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->resolveInstituteId($request);

        $institute = $instituteId ? Institute::find($instituteId) : null;
        $teachers = $instituteId
            ? Teacher::where('institute_id', $instituteId)->with('user')->get()
            : collect();

        return view('institute.courses.add', compact('subdomainParam', 'institute', 'teachers'));
    }

    /**
     * Store a newly created course.
     */
    public function create(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->resolveInstituteId($request);

        if (! $instituteId) {
            abort(404, 'Institute not found.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,published',
            'excerpt' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'author' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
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

        [$authorType, $authorId, $teacherId, $authorName] = $this->parseAuthor($request->input('author'), $instituteId);

        $slug = ! empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);

        Course::create([
            'institute_id' => $instituteId,
            'code' => $request->code,
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'description' => $request->description,
            'featured_image' => $featuredImagePath,
            'banner_image' => $bannerImagePath,
            'cover_image' => $featuredImagePath,
            'teacher_id' => $teacherId,
            'author_type' => $authorType,
            'author_id' => $authorId,
            'author_name' => $authorName,
            'price' => $request->price ?? 0,
            'status' => $request->status,
        ]);

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display course details/edit form.
     */
    public function show(Request $request, $institute, ?string $uuid = null): View
    {
        $targetUuid = $uuid ?: (is_string($institute) ? $institute : $request->route('uuid'));
        $instituteId = $this->resolveInstituteId($request);

        $course = Course::where('uuid', $targetUuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();

        $subdomainParam = $this->resolveSubdomain($request);
        $instituteModel = $instituteId ? Institute::find($instituteId) : null;
        $teachers = $instituteId
            ? Teacher::where('institute_id', $instituteId)->with('user')->get()
            : collect();

        return view('institute.courses.show', [
            'course' => $course,
            'subdomainParam' => $subdomainParam,
            'institute' => $instituteModel,
            'teachers' => $teachers,
        ]);
    }

    /**
     * Update an existing course.
     */
    public function update(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->resolveInstituteId($request);

        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,published',
            'excerpt' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'author' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $course = Course::where('uuid', $request->uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();

        $slug = ! empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);

        $data = [
            'code' => $request->code,
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'description' => $request->description,
            'price' => $request->price ?? 0,
            'status' => $request->status,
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
            [$authorType, $authorId, $teacherId, $authorName] = $this->parseAuthor($request->input('author'), $instituteId);
            $data['author_type'] = $authorType;
            $data['author_id'] = $authorId;
            $data['teacher_id'] = $teacherId;
            $data['author_name'] = $authorName;
        }

        $course->update($data);

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Soft delete a course.
     */
    public function delete(Request $request): RedirectResponse
    {
        $subdomainParam = $this->resolveSubdomain($request);
        $instituteId = $this->resolveInstituteId($request);

        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
        ]);

        $course = Course::where('uuid', $request->uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();

        $course->delete();

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Display soft-deleted courses.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->resolveInstituteId($request);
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
        $instituteId = $this->resolveInstituteId($request);

        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
        ]);

        $course = Course::onlyTrashed()
            ->where('uuid', $request->uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();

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
        $instituteId = $this->resolveInstituteId($request);

        Course::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->restore();

        return redirect()->route('institute-courses', ['institute' => $subdomainParam])
            ->with('success', 'All courses restored successfully.');
    }

    /**
     * Parse author selection into type, id, teacher_id, and name.
     */
    protected function parseAuthor(?string $authorInput, ?int $instituteId): array
    {
        $authorType = null;
        $authorId = null;
        $teacherId = null;
        $authorName = null;

        if (! empty($authorInput)) {
            if (str_starts_with($authorInput, 'institute:')) {
                $id = (int) substr($authorInput, 10);
                $inst = Institute::find($id);
                if ($inst) {
                    $authorType = 'institute';
                    $authorId = $inst->id;
                    $authorName = $inst->name;
                }
            } elseif (str_starts_with($authorInput, 'teacher:')) {
                $id = (int) substr($authorInput, 8);
                $teacher = Teacher::with('user')->find($id);
                if ($teacher) {
                    $authorType = 'teacher';
                    $authorId = $teacher->id;
                    $teacherId = $teacher->id;
                    $authorName = $teacher->user->name ?? 'Teacher';
                }
            }
        }

        return [$authorType, $authorId, $teacherId, $authorName];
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
