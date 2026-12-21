<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display published courses for the student's institute in a frontend grid view.
     */
    public function index(Request $request, ?Institute $institute = null): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $resolvedInstitute = $this->resolveTargetInstitute($request, $institute);

        if (! $user->isSuperAdminOrAdmin()) {
            if (! $resolvedInstitute instanceof Institute || ! $user->belongsToInstitute($resolvedInstitute)) {
                abort(403, 'Invalid access.');
            }
        }

        if (! $resolvedInstitute instanceof Institute) {
            abort(404, 'Institute not found.');
        }

        $search = trim((string) $request->input('search', ''));
        $courseType = trim((string) $request->input('course_type', ''));

        $query = Course::query()
            ->where('institute_id', $resolvedInstitute->id)
            ->where('status', 'published')
            ->with([
                'teacher.user',
                'institute',
                'modules' => fn ($moduleQuery) => $moduleQuery
                    ->withCount('chapters')
                    ->withSum('chapters as chapters_duration_minutes', 'duration_minutes')
                    ->orderByPivot('order'),
            ])
            ->withCount('modules');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if (in_array($courseType, [Course::TYPE_SINGLE_MODULE, Course::TYPE_MULTI_MODULE], true)) {
            $query->where('course_type', $courseType);
        }

        $courses = $query->latest()->paginate(9)->withQueryString();

        $totalPublishedCourses = Course::query()
            ->where('institute_id', $resolvedInstitute->id)
            ->where('status', 'published')
            ->count();

        $student = Student::query()
            ->where('user_id', $user->id)
            ->where('institute_id', $resolvedInstitute->id)
            ->first();

        return view('student.courses.index', [
            'institute' => $resolvedInstitute,
            'student' => $student,
            'courses' => $courses,
            'totalPublishedCourses' => $totalPublishedCourses,
            'subdomainParam' => $resolvedInstitute->subdomain,
        ]);
    }

    /**
     * Display a published course syllabus with modules and chapters for a student.
     */
    public function show(Request $request, Institute $institute, string $uuid): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        if (! $user->isSuperAdminOrAdmin() && ! $user->belongsToInstitute($institute)) {
            abort(403, 'Invalid access.');
        }

        $courseQuery = Course::query()
            ->where('uuid', $uuid)
            ->where('institute_id', $institute->id);

        if (! $user->isSuperAdminOrAdmin() && ! $user->isInstituteAdmin()) {
            $courseQuery->where('status', 'published');
        }

        $course = $courseQuery
            ->with([
                'teacher.user',
                'institute',
                'modules' => fn ($moduleQuery) => $moduleQuery
                    ->with([
                        'chapters' => fn ($chapterQuery) => $chapterQuery->orderBy('order')->orderBy('id'),
                    ])
                    ->orderByPivot('order'),
            ])
            ->firstOrFail();

        $student = Student::query()
            ->where('user_id', $user->id)
            ->where('institute_id', $institute->id)
            ->first();

        $totalChapters = $course->modules->sum(fn (Module $module): int => $module->chapters->count());
        $totalDurationMinutes = $course->modules->sum(
            fn (Module $module): int => (int) $module->chapters->sum('duration_minutes')
        );

        return view('student.courses.show', [
            'institute' => $institute,
            'student' => $student,
            'course' => $course,
            'totalChapters' => $totalChapters,
            'totalDurationMinutes' => $totalDurationMinutes,
            'subdomainParam' => $institute->subdomain,
        ]);
    }

    /**
     * Resolve the target institute from route parameter, attributes, or authenticated user.
     */
    private function resolveTargetInstitute(Request $request, ?Institute $institute = null): ?Institute
    {
        if ($institute instanceof Institute) {
            return $institute;
        }

        $attrInstitute = $request->attributes->get('institute');
        if ($attrInstitute instanceof Institute) {
            return $attrInstitute;
        }

        $routeInstitute = $request->route('institute');
        if ($routeInstitute instanceof Institute) {
            return $routeInstitute;
        }

        if (is_string($routeInstitute) && $routeInstitute !== '') {
            return Institute::where('subdomain', $routeInstitute)->first();
        }

        return $request->user()?->institute;
    }
}
