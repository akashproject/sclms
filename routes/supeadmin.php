<?php

use App\Http\Controllers\Administrator\IndexController;
use App\Http\Controllers\Administrator\InstituteController;
use App\Http\Controllers\Administrator\MenuController;
use App\Http\Controllers\Administrator\PageController;
use App\Http\Controllers\Administrator\PermissionController;
use App\Http\Controllers\Administrator\RoleController;
use App\Http\Controllers\Administrator\SettingController;
use App\Http\Controllers\Administrator\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'administrator'], function () {
    Route::group(['middleware' => ['auth', 'superadmin']], function () {
        Route::get('/', [IndexController::class, 'dashboard'])->name('admin-dashboard');

        // Page
        Route::get('/pages', [PageController::class, 'index'])->name('admin-pages');
        Route::get('/trash-pages', [PageController::class, 'trash'])->name('admin-trash-pages');
        Route::get('/add-page', [PageController::class, 'Add'])->name('admin-add-page');
        Route::get('/view-page/{uuid}', [PageController::class, 'show'])->name('admin-view-page');
        Route::post('/create-page', [PageController::class, 'create'])->name('admin-create-page');
        Route::put('/update-page', [PageController::class, 'update'])->name('admin-update-page');
        Route::delete('/delete-page', [PageController::class, 'delete'])->name('admin-delete-page');
        Route::put('/restore-page', [PageController::class, 'restore'])->name('admin-restore-page');
        Route::put('/restore-all-page', [PageController::class, 'restoreAll'])->name('admin-restore-all-page');

        // Institutes
        Route::get('/institutes', [InstituteController::class, 'index'])->name('admin-institutes');
        Route::get('/institutes/trash', [InstituteController::class, 'trash'])->name('admin-institutes.trash');
        Route::get('/institute/add', [InstituteController::class, 'add'])->name('institute.add');
        Route::get('/institute/{uuid}', [InstituteController::class, 'show'])->name('institute.show');
        Route::post('/institute/create', [InstituteController::class, 'store'])->name('institute.store');
        Route::put('/institute/update', [InstituteController::class, 'update'])->name('institute.update');
        Route::post('/institute/restore', [InstituteController::class, 'restore'])->name('institute.restore');
        Route::post('/institute/restore-all', [InstituteController::class, 'restoreAll'])->name('institute.restore-all');
        Route::match(['post', 'delete'], '/institute/delete', [InstituteController::class, 'delete'])->name('institute.delete');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('admin-users');
        Route::get('/user/add', [UserController::class, 'add'])->name('user.add');
        Route::get('/user/{uuid}', [UserController::class, 'show'])->name('user.show');

        // Settings
        Route::get('/settings', [SettingController::class, 'show'])->name('admin-settings');
        Route::post('/save-settings', [SettingController::class, 'save'])->name('admin-save-settings');

        // Menus
        Route::get('/menus', [MenuController::class, 'index'])->name('admin-menus');
        Route::get('/add-menu', [MenuController::class, 'add'])->name('admin-add-menu');
        Route::post('/create-menu', [MenuController::class, 'create'])->name('admin-create-menu');
        Route::get('/view-menu/{id}', [MenuController::class, 'show'])->name('admin-view-menu');
        Route::put('/update-menu', [MenuController::class, 'update'])->name('admin-update-menu');
        Route::delete('/delete-menu', [MenuController::class, 'delete'])->name('admin-delete-menu');
        Route::get('/menu-builder/{id}', [MenuController::class, 'builder'])->name('admin-menu-builder');
        Route::post('/create-menu-item', [MenuController::class, 'createItem'])->name('admin-create-menu-item');
        Route::put('/update-menu-item', [MenuController::class, 'updateItem'])->name('admin-update-menu-item');
        Route::delete('/delete-menu-item', [MenuController::class, 'deleteItem'])->name('admin-delete-menu-item');
        Route::post('/order-menu-item', [MenuController::class, 'orderItems'])->name('admin-order-menu-item');

        // Roles & Permissions
        Route::get('/roles', [RoleController::class, 'index'])->name('admin-roles');
        Route::post('/create-role', [RoleController::class, 'create'])->name('admin-create-role');
        Route::post('/create-user', [RoleController::class, 'createUser'])->name('admin-create-user');
        Route::post('/assign-user-role', [RoleController::class, 'assignRole'])->name('admin-assign-user-role');
        Route::post('/update-role/{id}', [RoleController::class, 'update'])->name('admin-update-role');

        Route::get('/permissions', [PermissionController::class, 'index'])->name('admin-permissions');
        Route::post('/create-permission', [PermissionController::class, 'create'])->name('admin-create-permission');
    });
});
