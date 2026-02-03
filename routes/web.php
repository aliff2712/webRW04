<?php

use Illuminate\Support\Facades\Route;

// PUBLIC CONTROLLERS
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ActivityController as PublicActivityController;
use App\Http\Controllers\Public\FinancialReportController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\IncomeController as AdminIncomeController;
use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN ONLY)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])
    ->name('public.index');

Route::get('/kegiatan', [PublicActivityController::class, 'index'])
    ->name('public.activities');

Route::get('/kegiatan/{id}', [PublicActivityController::class, 'show'])
    ->name('public.activity-detail');

Route::get('/laporan-keuangan', [FinancialReportController::class, 'index'])
    ->name('public.financial-report');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('activities', AdminActivityController::class);
        Route::resource('incomes', AdminIncomeController::class);
        Route::resource('expenses', AdminExpenseController::class);
    });

// REDIRECT /dashboard ke /admin/dashboard untuk user yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');
});