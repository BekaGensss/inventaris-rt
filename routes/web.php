<?php

use App\Http\Controllers\AiSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if (str_contains($clean, '..') || ! preg_match('#^(items|avatars|item_logs)/[a-zA-Z0-9._-]+$#', $clean)) {
        abort(404);
    }

    if (! Storage::disk('public')->exists($clean)) {
        abort(404);
    }

    return Storage::disk('public')->response($clean, null, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('media.show');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/login/demo', [AuthController::class, 'demoLogin'])->middleware('throttle:login')->name('login.demo');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/ai/analyze-image', [ItemController::class, 'analyzeImage'])->middleware('throttle:ai-analyze')->name('ai.analyze');

    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::post('/items/{item}/logs', [ItemController::class, 'storeLog'])->name('items.logs.store');
    Route::get('/items/{item}/label', [ItemController::class, 'label'])->name('items.label');
    Route::get('/labels/print', [ItemController::class, 'batchLabels'])->name('items.labels.batch');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->middleware('permission:can_export')->name('reports.excel');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->middleware('permission:can_export')->name('reports.csv');
    Route::get('/reports/print', [ReportController::class, 'print'])->middleware('permission:can_export')->name('reports.print');

    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->middleware('permission:can_delete')->name('items.destroy');

    Route::middleware('permission:can_manage_masters')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
    });

    Route::middleware('permission:can_manage_users')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/directory', [UserController::class, 'directory'])->name('users.directory');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleAccess'])->name('users.toggle');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/ai-settings', [AiSettingController::class, 'index'])->name('ai.settings.index');
        Route::post('/ai-settings', [AiSettingController::class, 'store'])->name('ai.settings.store');
        Route::delete('/ai-settings', [AiSettingController::class, 'destroy'])->name('ai.settings.destroy');
    });
});
