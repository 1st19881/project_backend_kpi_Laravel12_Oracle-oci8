<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KpiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| Static Asset Route (IIS workaround)
|--------------------------------------------------------------------------
| IIS virtual directory cannot serve static files directly,
| so we route them through Laravel.
*/
Route::get('css/{file}', function ($file) {
    $path = public_path('css/' . $file);
    if (!file_exists($path)) abort(404);
    return Response::file($path, ['Content-Type' => 'text/css']);
})->where('file', '.*');

Route::get('js/{file}', function ($file) {
    $path = public_path('js/' . $file);
    if (!file_exists($path)) abort(404);
    $mime = str_ends_with($file, '.map') ? 'application/json' : 'application/javascript';
    return Response::file($path, ['Content-Type' => $mime]);
})->where('file', '.*');

Route::get('favicon.ico', function () {
    $path = public_path('favicon.ico');
    if (!file_exists($path)) abort(404);
    return Response::file($path, ['Content-Type' => 'image/x-icon']);
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login / Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // KPI Management
    Route::get('/kpi', [KpiController::class, 'index'])->name('kpi.index');
    Route::get('/kpi/{id}', [KpiController::class, 'show'])->name('kpi.show');
});

/*
|--------------------------------------------------------------------------
| Default Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});
