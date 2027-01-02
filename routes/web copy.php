<?php

use App\Http\Controllers\Admin\BookCategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IconController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\UnitsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Sites\HomeController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'show')->name('login')->middleware('guest');
    Route::post('login', 'login')->middleware('throttle:6,1');
    Route::post('register', 'register');
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google')->middleware('guest');
    Route::get('auth/google/callback', 'handleGoogleCallback')->name('auth.google.callback')->middleware('guest');
    Route::post('logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('site.home');
    Route::get('/supports', [HomeController::class, 'support'])->name('site.support');
    Route::get('/books', [HomeController::class, 'books'])->name('site.books');

});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'ensure.admin'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('admin.home');

        Route::prefix('dashboard')->name('dashboard.')->controller(DashboardController::class)->group(function () {
            Route::get('/', DashboardController::class)->name('dashboard');
        });

        Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
            Route::get('users/export', 'export')->name('export');
            Route::post('users/import', 'import')->name('import');
            Route::delete('users/bulk-destroy', 'bulkDestroy')->name('bulk-destroy');
        });
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);

        // Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export');
        // Route::post('roles/import', [RoleController::class, 'import'])->name('roles.import');
        // Route::delete('roles/bulk-destroy', [RoleController::class, 'bulkDestroy'])->name('roles.bulk-destroy');
        // Route::resource('roles', RoleController::class)->except(['create', 'edit', 'show']);

        // Route::get('categories/export', [CategoryController::class, 'export'])->name('categories.export');
        // Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
        // Route::delete('categories/bulk-destroy', [CategoryController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
        // Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);

        // Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        // Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export');
        // Route::post('permissions/import', [PermissionController::class, 'import'])->name('permissions.import');
        // Route::patch('permissions/{role}', [PermissionController::class, 'update'])->name('permissions.update');

        // Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
        //     Route::get('/', 'index')->name('index');
        //     Route::get('/create', 'create')->name('create');
        //     Route::post('/', 'store')->name('store');
        //     Route::get('/import', 'import')->name('import');
        //     Route::get('/export', 'export')->name('export');
        //     Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
        //     Route::get('/{icon}/edit', 'edit')->name('edit');
        //     Route::put('/{icon}', 'update')->name('update');
        //     Route::delete('/{icon}', 'destroy')->name('destroy');
        // });

        Route::prefix('categories')->name('categories.')->controller(CategoryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{icon}/edit', 'edit')->name('edit');
            Route::put('/{icon}', 'update')->name('update');
            Route::delete('/{icon}', 'destroy')->name('destroy');
        });

        Route::prefix('roles')->name('roles.')->controller(RoleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{icon}/edit', 'edit')->name('edit');
            Route::put('/{icon}', 'update')->name('update');
            Route::delete('/{icon}', 'destroy')->name('destroy');
        });

        // Phần quyền
        Route::prefix('permissions')->name('permissions.')->controller(PermissionController::class)->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index');
            Route::get('/export', [PermissionController::class, 'export'])->name('export');
            Route::post('/import', [PermissionController::class, 'import'])->name('import');
            Route::patch('/{role}', [PermissionController::class, 'update'])->name('update');
        });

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

        Route::prefix('books')->name('books.')->controller(BookController::class)->group(function () {
            Route::post('/categories', [BookCategoryController::class, 'store'])->name('categories.store');
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::patch('/{book}/visibility', 'toggleVisibility')->name('visibility');
            Route::get('/{book}/edit', 'edit')->name('edit');
            Route::put('/{book}', 'update')->name('update');
            Route::delete('/{book}', 'destroy')->name('destroy');
        });

        Route::prefix('supports')->name('support.')->controller(SupportController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{support}/edit', 'edit')->name('edit');
            Route::put('/{support}', 'update')->name('update');
            Route::delete('/{support}', 'destroy')->name('destroy');
        });

        Route::prefix('units')->name('units.')->controller(UnitsController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{unit}/edit', 'edit')->name('edit');
            Route::put('/{unit}', 'update')->name('update');
            Route::delete('/{unit}', 'destroy')->name('destroy');
        });
    });
