<?php

use App\Http\Controllers\Institute\CenterController;
use App\Http\Controllers\Institute\ChapterController;
use App\Http\Controllers\Institute\CourseController;
use App\Http\Controllers\Institute\IndexController;
use App\Http\Controllers\Institute\ModuleController;
use App\Http\Controllers\Institute\StudentController;
use App\Http\Controllers\Institute\TrainerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Models\Institute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$domain = env('APP_DOMAIN', 'learnersmall.local');

$registerInstituteRoutes = function (bool $named = true, bool $includeRoot = false): void {
    $route = fn ($method, string $uri, array $action, string $name) => tap(
        Route::$method($uri, $action),
        fn ($registered) => $named ? $registered->name($name) : null
    );

    if ($includeRoot) {
        $route('get', '/', [IndexController::class, 'dashboard'], 'institute-dashboard');
        Route::get('/dashboard', [IndexController::class, 'dashboard']);
    }

    // Centers
    $route('get', '/centers', [CenterController::class, 'index'], 'institute-centers');
    $route('get', '/trash-centers', [CenterController::class, 'trash'], 'institute-trash-centers');
    $route('get', '/add-center', [CenterController::class, 'add'], 'institute-add-center');
    $route('get', '/get-cities', [CenterController::class, 'getCities'], 'institute-get-cities');
    $route('get', '/view-center/{uuid}', [CenterController::class, 'show'], 'institute-view-center');
    $route('post', '/create-center', [CenterController::class, 'create'], 'institute-create-center');
    $route('put', '/update-center', [CenterController::class, 'update'], 'institute-update-center');
    $route('delete', '/delete-center', [CenterController::class, 'delete'], 'institute-delete-center');
    $route('put', '/restore-center', [CenterController::class, 'restore'], 'institute-restore-center');
    $route('put', '/restore-all-center', [CenterController::class, 'restoreAll'], 'institute-restore-all-center');

    // Courses & Course Curriculum
    if (! $named) {
        $route('get', '/courses', [CourseController::class, 'index'], 'institute-courses');
    }
    $route('get', '/trash-courses', [CourseController::class, 'trash'], 'institute-trash-courses');
    $route('get', '/add-course', [CourseController::class, 'add'], 'institute-add-course');
    $route('get', '/view-course/{uuid}', [CourseController::class, 'show'], 'institute-view-course');
    $route('post', '/create-course', [CourseController::class, 'create'], 'institute-create-course');
    $route('put', '/update-course', [CourseController::class, 'update'], 'institute-update-course');
    $route('delete', '/delete-course', [CourseController::class, 'delete'], 'institute-delete-course');
    $route('put', '/restore-course', [CourseController::class, 'restore'], 'institute-restore-course');
    $route('put', '/restore-all-course', [CourseController::class, 'restoreAll'], 'institute-restore-all-course');
    $route('post', '/courses/{uuid}/attach-module', [CourseController::class, 'attachModule'], 'institute-course-attach-module');
    $route('post', '/courses/{uuid}/create-module', [CourseController::class, 'storeCourseModule'], 'institute-course-create-module');
    $route('put', '/courses/{uuid}/module-order', [CourseController::class, 'updateModuleOrder'], 'institute-course-module-order');
    $route('delete', '/courses/{uuid}/detach-module', [CourseController::class, 'detachModule'], 'institute-course-detach-module');

    // Modules
    $route('get', '/modules', [ModuleController::class, 'index'], 'institute-modules');
    $route('get', '/trash-modules', [ModuleController::class, 'trash'], 'institute-trash-modules');
    $route('get', '/add-module', [ModuleController::class, 'add'], 'institute-add-module');
    $route('get', '/view-module/{uuid}', [ModuleController::class, 'show'], 'institute-view-module');
    $route('post', '/create-module', [ModuleController::class, 'create'], 'institute-create-module');
    $route('put', '/update-module', [ModuleController::class, 'update'], 'institute-update-module');
    $route('delete', '/delete-module', [ModuleController::class, 'delete'], 'institute-delete-module');
    $route('put', '/restore-module', [ModuleController::class, 'restore'], 'institute-restore-module');
    $route('put', '/restore-all-module', [ModuleController::class, 'restoreAll'], 'institute-restore-all-module');

    // Chapters under Modules (ONLY PDF or Video)
    $route('post', '/modules/{uuid}/chapters', [ChapterController::class, 'create'], 'institute-create-chapter');
    $route('put', '/chapters/{uuid}', [ChapterController::class, 'update'], 'institute-update-chapter');
    $route('delete', '/chapters/{uuid}', [ChapterController::class, 'delete'], 'institute-delete-chapter');

    // Students
    $route('get', '/students', [StudentController::class, 'index'], 'institute-students');
    $route('get', '/trash-students', [StudentController::class, 'trash'], 'institute-trash-students');
    $route('get', '/add-student', [StudentController::class, 'add'], 'institute-add-student');
    $route('get', '/view-student/{uuid}', [StudentController::class, 'show'], 'institute-view-student');
    $route('post', '/create-student', [StudentController::class, 'create'], 'institute-create-student');
    $route('put', '/update-student', [StudentController::class, 'update'], 'institute-update-student');
    $route('delete', '/delete-student', [StudentController::class, 'delete'], 'institute-delete-student');
    $route('put', '/restore-student', [StudentController::class, 'restore'], 'institute-restore-student');
    $route('put', '/restore-all-student', [StudentController::class, 'restoreAll'], 'institute-restore-all-student');

    // Trainers
    $route('get', '/trainers', [TrainerController::class, 'index'], 'institute-trainers');
    $route('get', '/trash-trainers', [TrainerController::class, 'trash'], 'institute-trash-trainers');
    $route('get', '/add-trainer', [TrainerController::class, 'add'], 'institute-add-trainer');
    $route('get', '/view-trainer/{uuid}', [TrainerController::class, 'show'], 'institute-view-trainer');
    $route('post', '/create-trainer', [TrainerController::class, 'create'], 'institute-create-trainer');
    $route('put', '/update-trainer', [TrainerController::class, 'update'], 'institute-update-trainer');
    $route('delete', '/delete-trainer', [TrainerController::class, 'delete'], 'institute-delete-trainer');
    $route('put', '/restore-trainer', [TrainerController::class, 'restore'], 'institute-restore-trainer');
    $route('put', '/restore-all-trainer', [TrainerController::class, 'restoreAll'], 'institute-restore-all-trainer');
};

Route::domain('{institute:subdomain}.'.$domain)->group(function () use ($registerInstituteRoutes) {
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/', [IndexController::class, 'portal'])->name('institute-dashboard');
        Route::get('/dashboard', [IndexController::class, 'portal']);
        Route::get('/courses', [CourseController::class, 'index'])->name('institute-courses');
        Route::get('/courses/{uuid}', [StudentCourseController::class, 'show'])->name('student-courses.show');
        Route::get('/profile', [ProfileController::class, 'index'])->name('institute-profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('institute-profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('institute-profile.password');
    });

    Route::group(['middleware' => ['auth', 'student']], function () {
        Route::get('/student', function (Request $request, Institute $institute): RedirectResponse {
            return redirect()->route('institute-dashboard', ['institute' => $institute->subdomain]);
        })->name('student-dashboard');
    });

    Route::group(['middleware' => ['auth', 'institute-admin']], function () use ($registerInstituteRoutes) {
        $registerInstituteRoutes(true, false);

        // Also allow with 'institute' prefix on subdomain (e.g. http://icaeduskillls.sclms.local/institute/add-course)
        Route::prefix('institute')->group(function () use ($registerInstituteRoutes) {
            $registerInstituteRoutes(false, true);
        });
    });
});
