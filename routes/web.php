<?php

use App\Http\Controllers\Admin\ConsultationHistoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FactController;
use App\Http\Controllers\Admin\HypothesisController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Tanpa Login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/konsultasi', [ConsultationController::class, 'create'])->name('consultation.create');
Route::post('/konsultasi', [ConsultationController::class, 'store'])->name('consultation.store');
Route::get('/konsultasi/{sessionCode}', [ConsultationController::class, 'show'])->name('consultation.show');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Panel Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('facts', FactController::class)->except(['show']);
    Route::resource('hypotheses', HypothesisController::class)->except(['show']);
    Route::resource('rules', RuleController::class)->except(['show']);
    Route::patch('rules/{rule}/toggle-validation', [RuleController::class, 'toggleValidation'])
        ->name('rules.toggle-validation');

    Route::get('consultations', [ConsultationHistoryController::class, 'index'])->name('consultations.index');
    Route::get('consultations/{consultation}', [ConsultationHistoryController::class, 'show'])->name('consultations.show');
    Route::delete('consultations/{consultation}', [ConsultationHistoryController::class, 'destroy'])->name('consultations.destroy');
});
