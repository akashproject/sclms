<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Institute\Concerns\ResolvesInstituteContext;
use App\Http\Controllers\Student\IndexController as StudentIndexController;
use App\Models\Center;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Trainer;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class IndexController extends Controller
{
    use ResolvesInstituteContext;

    /**
     * Dispatch the root institute subdomain URL to either the student portal
     * or the institute staff dashboard while keeping the subdomain root URL unchanged.
     */
    public function portal(Request $request, ?Institute $institute = null): View|RedirectResponse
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
            return app(StudentIndexController::class)->index($request, $targetInstitute);
        }

        return $this->dashboard($request, $targetInstitute);
    }

    /**
     * Display the institute portal dashboard, including the separate view
     * matching the authenticated user's role (institute, center, or trainer).
     */
    public function dashboard(Request $request, ?Institute $institute = null): View
    {
        $resolvedInstitute = $institute ?? $request->attributes->get('institute') ?? $request->user()?->institute;
        $instituteId = $resolvedInstitute instanceof Institute
            ? (int) $resolvedInstitute->id
            : ($request->user()?->institute_id !== null ? (int) $request->user()->institute_id : null);

        $subdomainParam = $resolvedInstitute instanceof Institute && ! empty($resolvedInstitute->subdomain)
            ? $resolvedInstitute->subdomain
            : $this->resolveSubdomain($request);

        $user = $request->user();
        $dashboardRole = $user instanceof User ? $user->resolveInstituteDashboardRole() : 'trainer';
        $dashboardView = "institute.dashboards.{$dashboardRole}";
        $isInstituteAdminDashboard = $dashboardRole === 'institute';

        $students = $this->paginateFilteredStudents($request, $instituteId);

        $viewData = [
            'dashboardRole' => $dashboardRole,
            'dashboardView' => $dashboardView,
            'isInstituteAdminDashboard' => $isInstituteAdminDashboard,
            'resolvedInstitute' => $resolvedInstitute,
            'subdomainParam' => $subdomainParam,
            'students' => $students,
        ];

        if ($instituteId === null) {
            return view('institute.dashboard', $viewData);
        }

        return match ($dashboardRole) {
            'institute' => view('institute.dashboard', array_merge(
                $viewData,
                $this->buildInstituteAdminData($instituteId),
            )),
            'center' => view('institute.dashboard', array_merge(
                $viewData,
                $this->buildCenterDashboardData($instituteId),
            )),
            default => view('institute.dashboard', array_merge(
                $viewData,
                $this->buildTrainerDashboardData($instituteId, $user),
            )),
        };
    }

    /**
     * Prepare comprehensive business reports, charts, and directory collections for Institute Admins.
     *
     * @return array<string, mixed>
     */
    private function buildInstituteAdminData(int $instituteId): array
    {
        $stats = $this->buildBusinessSummary($instituteId);

        $centersReport = Center::query()
            ->where('institute_id', $instituteId)
            ->withCount('trainers')
            ->latest()
            ->limit(15)
            ->get();

        $teachersReport = Teacher::query()
            ->where('institute_id', $instituteId)
            ->with('user')
            ->latest()
            ->limit(15)
            ->get();

        $trainersReport = Trainer::query()
            ->where('institute_id', $instituteId)
            ->with('center')
            ->latest()
            ->limit(15)
            ->get();

        $coursesReport = Course::query()
            ->where('institute_id', $instituteId)
            ->with(['modules' => fn ($query) => $query->withCount('chapters')])
            ->withCount('modules')
            ->latest()
            ->limit(15)
            ->get();

        $charts = $this->buildChartDatasets($instituteId, $stats, $centersReport);

        return compact('stats', 'centersReport', 'teachersReport', 'trainersReport', 'coursesReport', 'charts');
    }

    /**
     * Prepare center-focused operations overview for Center role users.
     *
     * @return array<string, mixed>
     */
    private function buildCenterDashboardData(int $instituteId): array
    {
        $centersReport = Center::query()
            ->where('institute_id', $instituteId)
            ->withCount('trainers')
            ->latest()
            ->limit(10)
            ->get();

        $trainersReport = Trainer::query()
            ->where('institute_id', $instituteId)
            ->with('center')
            ->latest()
            ->limit(10)
            ->get();

        $centerSummary = [
            'total_centers' => Center::where('institute_id', $instituteId)->count(),
            'active_centers' => Center::where('institute_id', $instituteId)->where('status', 'active')->count(),
            'total_trainers' => Trainer::where('institute_id', $instituteId)->count(),
            'active_trainers' => Trainer::where('institute_id', $instituteId)->where('status', 'active')->count(),
            'published_courses' => Course::where('institute_id', $instituteId)->where('status', 'published')->count(),
        ];

        return compact('centersReport', 'trainersReport', 'centerSummary');
    }

    /**
     * Prepare trainer-focused schedule, assigned center, and curriculum overview for Trainers.
     *
     * @return array<string, mixed>
     */
    private function buildTrainerDashboardData(int $instituteId, ?User $user): array
    {
        $trainerProfile = $user !== null
            ? Trainer::where('institute_id', $instituteId)->where('user_id', $user->id)->with('center')->first()
            : null;

        $coursesReport = Course::query()
            ->where('institute_id', $instituteId)
            ->where('status', 'published')
            ->with(['modules' => fn ($query) => $query->withCount('chapters')])
            ->withCount('modules')
            ->latest()
            ->limit(10)
            ->get();

        $trainerCenter = $trainerProfile !== null ? $trainerProfile->center : null;

        $trainerSummary = [
            'published_courses' => Course::where('institute_id', $instituteId)->where('status', 'published')->count(),
            'active_modules' => Module::where('institute_id', $instituteId)->where('status', 'active')->count(),
            'total_chapters' => Chapter::whereHas('module', fn ($q) => $q->where('institute_id', $instituteId))->count(),
            'center_name' => $trainerCenter !== null ? $trainerCenter->name : 'Institute Level',
        ];

        return compact('trainerProfile', 'coursesReport', 'trainerSummary');
    }

    /**
     * Paginate searchable student records scoped to the institute.
     *
     * @return LengthAwarePaginator<int, Student>
     */
    private function paginateFilteredStudents(Request $request, ?int $instituteId): LengthAwarePaginator
    {
        $search = $request->input('search');
        $status = $request->input('status');

        return Student::with('user')
            ->when($instituteId, fn (Builder $query, int $id) => $query->where('institute_id', $id))
            ->when($search, function (Builder $query, mixed $term): void {
                $termString = is_string($term) ? trim($term) : '';
                if ($termString === '') {
                    return;
                }

                $query->where(function (Builder $q) use ($termString): void {
                    $q->where('code', 'like', "%{$termString}%")
                        ->orWhere('first_name', 'like', "%{$termString}%")
                        ->orWhere('last_name', 'like', "%{$termString}%")
                        ->orWhere('phone', 'like', "%{$termString}%")
                        ->orWhere('email', 'like', "%{$termString}%")
                        ->orWhereHas('user', function (Builder $uq) use ($termString): void {
                            $uq->where('name', 'like', "%{$termString}%")
                                ->orWhere('email', 'like', "%{$termString}%")
                                ->orWhere('mobile', 'like', "%{$termString}%");
                        });
                });
            })
            ->when($status, function (Builder $query, mixed $value): void {
                if (is_string($value) && in_array($value, ['active', 'inactive'], true)) {
                    $query->where('status', $value);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Compute aggregate KPI metrics across centers, teachers, trainers, students, and courses.
     *
     * @return array<string, mixed>
     */
    private function buildBusinessSummary(int $instituteId): array
    {
        $totalCenters = Center::where('institute_id', $instituteId)->count();
        $activeCenters = Center::where('institute_id', $instituteId)->where('status', 'active')->count();
        $inactiveCenters = $totalCenters - $activeCenters;
        $coveredCenters = Center::where('institute_id', $instituteId)->has('trainers')->count();

        $totalTeachers = Teacher::where('institute_id', $instituteId)->count();
        $activeTeachers = Teacher::where('institute_id', $instituteId)->where('status', 'active')->count();

        $totalTrainers = Trainer::where('institute_id', $instituteId)->count();
        $activeTrainers = Trainer::where('institute_id', $instituteId)->where('status', 'active')->count();
        $loginEnabledTrainers = Trainer::where('institute_id', $instituteId)->where('login_enabled', true)->count();

        $totalStudents = Student::where('institute_id', $instituteId)->count();
        $activeStudents = Student::where('institute_id', $instituteId)->where('status', 'active')->count();
        $inactiveStudents = $totalStudents - $activeStudents;
        $recentStudents = Student::where('institute_id', $instituteId)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        $totalCourses = Course::where('institute_id', $instituteId)->count();
        $publishedCourses = Course::where('institute_id', $instituteId)->where('status', 'published')->count();
        $draftCourses = $totalCourses - $publishedCourses;
        $singleModuleCourses = Course::where('institute_id', $instituteId)->where('course_type', Course::TYPE_SINGLE_MODULE)->count();
        $multiModuleCourses = Course::where('institute_id', $instituteId)->where('course_type', Course::TYPE_MULTI_MODULE)->count();
        $totalCatalogValue = (float) Course::where('institute_id', $instituteId)->where('status', 'published')->sum('price');

        $totalModules = Module::where('institute_id', $instituteId)->count();
        $totalChapters = Chapter::whereHas('module', fn ($q) => $q->where('institute_id', $instituteId))->count();

        $facultyTotal = $totalTeachers + $totalTrainers;
        $facultyActive = $activeTeachers + $activeTrainers;

        return [
            'centers' => [
                'total' => $totalCenters,
                'active' => $activeCenters,
                'inactive' => $inactiveCenters,
                'staffed' => $coveredCenters,
                'coverage_rate' => $totalCenters > 0 ? (int) round(($coveredCenters / $totalCenters) * 100) : 0,
            ],
            'teachers' => [
                'total' => $totalTeachers,
                'active' => $activeTeachers,
                'inactive' => $totalTeachers - $activeTeachers,
            ],
            'trainers' => [
                'total' => $totalTrainers,
                'active' => $activeTrainers,
                'inactive' => $totalTrainers - $activeTrainers,
                'login_enabled' => $loginEnabledTrainers,
            ],
            'faculty' => [
                'total' => $facultyTotal,
                'active' => $facultyActive,
            ],
            'students' => [
                'total' => $totalStudents,
                'active' => $activeStudents,
                'inactive' => $inactiveStudents,
                'recent_30d' => $recentStudents,
                'active_rate' => $totalStudents > 0 ? (int) round(($activeStudents / $totalStudents) * 100) : 0,
            ],
            'courses' => [
                'total' => $totalCourses,
                'published' => $publishedCourses,
                'draft' => $draftCourses,
                'single_module' => $singleModuleCourses,
                'multi_module' => $multiModuleCourses,
                'catalog_value' => $totalCatalogValue,
                'modules' => $totalModules,
                'chapters' => $totalChapters,
            ],
        ];
    }

    /**
     * Build database-agnostic series datasets for ApexCharts graphs.
     *
     * @param  array<string, mixed>  $stats
     * @param  Collection<int, Center>  $centersReport
     * @return array<string, mixed>
     */
    private function buildChartDatasets(int $instituteId, array $stats, Collection $centersReport): array
    {
        $monthBuckets = [];
        $monthLabels = [];
        $startMonth = CarbonImmutable::now()->startOfMonth()->subMonths(5);

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->addMonths($i);
            $key = $month->format('Y-m');
            $monthBuckets[$key] = ['students' => 0, 'centers' => 0, 'faculty' => 0];
            $monthLabels[] = $month->format('M Y');
        }

        $windowStart = $startMonth->toDateTimeString();

        $studentDates = Student::where('institute_id', $instituteId)
            ->where('created_at', '>=', $windowStart)
            ->pluck('created_at');

        foreach ($studentDates as $createdAt) {
            if ($createdAt !== null) {
                $key = $createdAt->format('Y-m');
                if (isset($monthBuckets[$key])) {
                    $monthBuckets[$key]['students']++;
                }
            }
        }

        $centerDates = Center::where('institute_id', $instituteId)
            ->where('created_at', '>=', $windowStart)
            ->pluck('created_at');

        foreach ($centerDates as $createdAt) {
            if ($createdAt !== null) {
                $key = $createdAt->format('Y-m');
                if (isset($monthBuckets[$key])) {
                    $monthBuckets[$key]['centers']++;
                }
            }
        }

        $teacherDates = Teacher::where('institute_id', $instituteId)
            ->where('created_at', '>=', $windowStart)
            ->pluck('created_at');
        $trainerDates = Trainer::where('institute_id', $instituteId)
            ->where('created_at', '>=', $windowStart)
            ->pluck('created_at');

        foreach ($teacherDates->concat($trainerDates) as $createdAt) {
            if ($createdAt !== null) {
                $key = $createdAt->format('Y-m');
                if (isset($monthBuckets[$key])) {
                    $monthBuckets[$key]['faculty']++;
                }
            }
        }

        $topCenters = $centersReport->take(6)->values();

        return [
            'monthly_growth' => [
                'labels' => $monthLabels,
                'students' => array_column($monthBuckets, 'students'),
                'centers' => array_column($monthBuckets, 'centers'),
                'faculty' => array_column($monthBuckets, 'faculty'),
            ],
            'entity_mix' => [
                'labels' => ['Centers', 'Teachers', 'Trainers', 'Students', 'Published Courses'],
                'series' => [
                    (int) $stats['centers']['total'],
                    (int) $stats['teachers']['total'],
                    (int) $stats['trainers']['total'],
                    (int) $stats['students']['total'],
                    (int) $stats['courses']['published'],
                ],
            ],
            'center_staffing' => [
                'labels' => $topCenters->pluck('name')->values()->all(),
                'trainers' => $topCenters->pluck('trainers_count')->map(fn ($count) => (int) $count)->values()->all(),
            ],
        ];
    }
}
