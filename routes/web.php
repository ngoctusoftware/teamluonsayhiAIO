<?php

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
