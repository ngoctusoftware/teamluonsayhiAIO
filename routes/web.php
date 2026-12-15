<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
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

Route::get('categories/{category:slug}', [CategoryController::class, 'show'])
    ->middleware('auth')
    ->name('categories.show');

Route::post('categories/reorder', [CategoryController::class, 'reorder'])
    ->middleware('auth')
    ->name('categories.reorder');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'ensure.admin'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('roles', AdminRoleController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::patch('permissions/{role}', [PermissionController::class, 'update'])->name('permissions.update');
    });
