<?php

use App\Http\Controllers\Institute\CenterController;
use App\Http\Controllers\Institute\CourseController;
use App\Http\Controllers\Institute\IndexController;
use App\Http\Controllers\Institute\StudentController;
use App\Http\Controllers\Institute\TrainerController;
use Illuminate\Support\Facades\Route;

$domain = env('APP_DOMAIN', 'learnersmall.local');

$registerInstituteRoutes = function (bool $named = true) {
    if ($named) {
        Route::get('/', [IndexController::class, 'dashboard'])->name('institute-dashboard');
        Route::get('/dashboard', [IndexController::class, 'dashboard']);

        // Centers
        Route::get('/centers', [CenterController::class, 'index'])->name('institute-centers');
        Route::get('/trash-centers', [CenterController::class, 'trash'])->name('institute-trash-centers');
        Route::get('/add-center', [CenterController::class, 'add'])->name('institute-add-center');
        Route::get('/get-cities', [CenterController::class, 'getCities'])->name('institute-get-cities');
        Route::get('/view-center/{uuid}', [CenterController::class, 'show'])->name('institute-view-center');
        Route::post('/create-center', [CenterController::class, 'create'])->name('institute-create-center');
        Route::put('/update-center', [CenterController::class, 'update'])->name('institute-update-center');
        Route::delete('/delete-center', [CenterController::class, 'delete'])->name('institute-delete-center');
        Route::put('/restore-center', [CenterController::class, 'restore'])->name('institute-restore-center');
        Route::put('/restore-all-center', [CenterController::class, 'restoreAll'])->name('institute-restore-all-center');

        // Course
        Route::get('/courses', [CourseController::class, 'index'])->name('institute-courses');
        Route::get('/trash-courses', [CourseController::class, 'trash'])->name('institute-trash-courses');
        Route::get('/add-course', [CourseController::class, 'add'])->name('institute-add-course');
        Route::get('/view-course/{uuid}', [CourseController::class, 'show'])->name('institute-view-course');
        Route::post('/create-course', [CourseController::class, 'create'])->name('institute-create-course');
        Route::put('/update-course', [CourseController::class, 'update'])->name('institute-update-course');
        Route::delete('/delete-course', [CourseController::class, 'delete'])->name('institute-delete-course');
        Route::put('/restore-course', [CourseController::class, 'restore'])->name('institute-restore-course');
        Route::put('/restore-all-course', [CourseController::class, 'restoreAll'])->name('institute-restore-all-course');

        // Students
        Route::get('/students', [StudentController::class, 'index'])->name('institute-students');
        Route::get('/add-student', [StudentController::class, 'add'])->name('institute-add-student');
        Route::get('/add-students', [StudentController::class, 'add']);
        Route::post('/create-student', [StudentController::class, 'create'])->name('institute-create-student');
        Route::put('/update-student', [StudentController::class, 'update'])->name('institute-update-student');
        Route::delete('/delete-student', [StudentController::class, 'delete'])->name('institute-delete-student');
        Route::put('/restore-student', [StudentController::class, 'restore'])->name('institute-restore-student');
        Route::put('/restore-all-student', [StudentController::class, 'restoreAll'])->name('institute-restore-all-student');

        // Trainers
        Route::get('/trainers', [TrainerController::class, 'index'])->name('institute-trainers');
        Route::get('/trash-trainers', [TrainerController::class, 'trash'])->name('institute-trash-trainers');
        Route::get('/add-trainer', [TrainerController::class, 'add'])->name('institute-add-trainer');
        Route::get('/view-trainer/{uuid}', [TrainerController::class, 'show'])->name('institute-view-trainer');
        Route::post('/create-trainer', [TrainerController::class, 'create'])->name('institute-create-trainer');
        Route::put('/update-trainer', [TrainerController::class, 'update'])->name('institute-update-trainer');
        Route::delete('/delete-trainer', [TrainerController::class, 'delete'])->name('institute-delete-trainer');
        Route::put('/restore-trainer', [TrainerController::class, 'restore'])->name('institute-restore-trainer');
        Route::put('/restore-all-trainer', [TrainerController::class, 'restoreAll'])->name('institute-restore-all-trainer');
    } else {
        Route::get('/', [IndexController::class, 'dashboard']);
        Route::get('/dashboard', [IndexController::class, 'dashboard']);

        // Centers
        Route::get('/centers', [CenterController::class, 'index']);
        Route::get('/trash-centers', [CenterController::class, 'trash']);
        Route::get('/add-center', [CenterController::class, 'add']);
        Route::get('/get-cities', [CenterController::class, 'getCities']);
        Route::get('/view-center/{uuid}', [CenterController::class, 'show']);
        Route::post('/create-center', [CenterController::class, 'create']);
        Route::put('/update-center', [CenterController::class, 'update']);
        Route::delete('/delete-center', [CenterController::class, 'delete']);
        Route::put('/restore-center', [CenterController::class, 'restore']);
        Route::put('/restore-all-center', [CenterController::class, 'restoreAll']);

        // Course
        Route::get('/courses', [CourseController::class, 'index']);
        Route::get('/trash-courses', [CourseController::class, 'trash']);
        Route::get('/add-course', [CourseController::class, 'add']);
        Route::get('/view-course/{uuid}', [CourseController::class, 'show']);
        Route::post('/create-course', [CourseController::class, 'create']);
        Route::put('/update-course', [CourseController::class, 'update']);
        Route::delete('/delete-course', [CourseController::class, 'delete']);
        Route::put('/restore-course', [CourseController::class, 'restore']);
        Route::put('/restore-all-course', [CourseController::class, 'restoreAll']);

        // Students
        Route::get('/students', [StudentController::class, 'index']);
        Route::get('/add-student', [StudentController::class, 'add']);
        Route::get('/add-students', [StudentController::class, 'add']);
        Route::post('/create-student', [StudentController::class, 'create']);
        Route::put('/update-student', [StudentController::class, 'update']);
        Route::delete('/delete-student', [StudentController::class, 'delete']);
        Route::put('/restore-student', [StudentController::class, 'restore']);
        Route::put('/restore-all-student', [StudentController::class, 'restoreAll']);

        // Trainers
        Route::get('/trainers', [TrainerController::class, 'index']);
        Route::get('/trash-trainers', [TrainerController::class, 'trash']);
        Route::get('/add-trainer', [TrainerController::class, 'add']);
        Route::get('/view-trainer/{uuid}', [TrainerController::class, 'show']);
        Route::post('/create-trainer', [TrainerController::class, 'create']);
        Route::put('/update-trainer', [TrainerController::class, 'update']);
        Route::delete('/delete-trainer', [TrainerController::class, 'delete']);
        Route::put('/restore-trainer', [TrainerController::class, 'restore']);
        Route::put('/restore-all-trainer', [TrainerController::class, 'restoreAll']);
    }
};

Route::domain('{institute:subdomain}.'.$domain)->group(function () use ($registerInstituteRoutes) {
    Route::group(['middleware' => ['auth', 'institute-admin']], function () use ($registerInstituteRoutes) {
        $registerInstituteRoutes(true);

        // Also allow with 'institute' prefix on subdomain (e.g. http://icaeduskillls.sclms.local/institute/add-course)
        Route::prefix('institute')->group(function () use ($registerInstituteRoutes) {
            $registerInstituteRoutes(false);
        });
    });
});
