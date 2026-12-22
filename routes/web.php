<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IconController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\LearnController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'show')->name('login')->middleware('guest');
    Route::post('login', 'login')->middleware('throttle:6,1');
    Route::post('register', 'register');
    Route::post('logout', 'logout')->name('logout');
});

Route::middleware('auth')->controller(LearnController::class)->group(function () {
    Route::get('/', 'preface')->name('preface');
    Route::get('books', 'books')->name('books');
    Route::post('books/{id}', 'choose')->name('choose');
    Route::get('units', 'units')->name('units');
    Route::get('units/{unit}', 'lesson')->name('lesson');
    Route::post('units/{unit}', 'complete')->name('complete');
    Route::get('tests', 'tests')->name('tests');
    Route::get('units/{unit}/test', 'test')->name('test');
    Route::post('units/{unit}/test', 'submit')->name('submit');
    Route::get('results/{attempt}', 'result')->name('result');
    Route::get('comments', 'comments')->name('comments');
    Route::post('comments', 'comment');
});

Route::get('categories/{category:slug}', [PublicCategoryController::class, 'show'])
    ->middleware('auth')
    ->name('categories.show');

Route::post('categories/reorder', [PublicCategoryController::class, 'reorder'])
    ->middleware('auth')
    ->name('categories.reorder');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'ensure.admin'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('admin.home');
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('users/export', [UserController::class, 'export'])->name('users.export');
        Route::post('users/import', [UserController::class, 'import'])->name('users.import');
        Route::delete('users/bulk-destroy', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);
        Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export');
        Route::post('roles/import', [RoleController::class, 'import'])->name('roles.import');
        Route::delete('roles/bulk-destroy', [RoleController::class, 'bulkDestroy'])->name('roles.bulk-destroy');
        Route::resource('roles', RoleController::class)->except(['create', 'edit', 'show']);
        Route::get('categories/export', [CategoryController::class, 'export'])->name('categories.export');
        Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
        Route::delete('categories/bulk-destroy', [CategoryController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export');
        Route::post('permissions/import', [PermissionController::class, 'import'])->name('permissions.import');
        Route::patch('permissions/{role}', [PermissionController::class, 'update'])->name('permissions.update');

        // Quản lý học tập
        Route::prefix('icons')->name('icons.')->controller(IconController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{icon}/edit', 'edit')->name('edit');
            Route::put('/{icon}', 'update')->name('update');
            Route::delete('/{icon}', 'destroy')->name('destroy');
        });
        Route::resource('books', BookController::class)->except('show');
    });
