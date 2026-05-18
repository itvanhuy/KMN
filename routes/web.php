<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PresidentAccountController;
use App\Http\Controllers\Admin\VicePresidentAccountController;
use App\Http\Controllers\President\RegistrationController as PresidentRegistrationController;
use App\Http\Controllers\President\VicePresidentController as PresidentVicePresidentController;
use App\Http\Controllers\VicePresident\RegistrationController as VicePresidentRegistrationController;
use App\Http\Controllers\Api\StatsController;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/clubs/{club}', [HomeController::class, 'show'])->name('clubs.show');

// Student
Route::middleware('auth')->group(function () {
    Route::post('/clubs/{club}/register', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])->name('registrations.my');
});

// ── Chủ nhiệm CLB ─────────────────────────────────────────────────────────────
Route::prefix('president')->name('president.')->middleware(['auth', 'president'])->group(function () {
    // Duyệt đơn
    Route::get('/registrations', [PresidentRegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/registrations/{registration}/approve', [PresidentRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{registration}/reject', [PresidentRegistrationController::class, 'reject'])->name('registrations.reject');

    // Phân quyền phó chủ nhiệm
    Route::get('/vice-president', [PresidentVicePresidentController::class, 'index'])->name('vice_president.index');
    Route::post('/vice-president', [PresidentVicePresidentController::class, 'store'])->name('vice_president.store');
    Route::post('/vice-president/{user}/reset-password', [PresidentVicePresidentController::class, 'resetPassword'])->name('vice_president.reset-password');
    Route::delete('/vice-president/{user}', [PresidentVicePresidentController::class, 'destroy'])->name('vice_president.destroy');
});

// ── Phó chủ nhiệm CLB ─────────────────────────────────────────────────────────
Route::prefix('vice-president')->name('vice_president.')->middleware(['auth', 'vice_president'])->group(function () {
    Route::get('/registrations', [VicePresidentRegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/registrations/{registration}/approve', [VicePresidentRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{registration}/reject', [VicePresidentRegistrationController::class, 'reject'])->name('registrations.reject');
});

// ── Admin ──────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Clubs
    Route::resource('clubs', ClubController::class);

    // Registrations
    Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');

    // Members
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::delete('/members/{clubMember}', [MemberController::class, 'destroy'])->name('members.destroy');

    // News
    Route::resource('news', NewsController::class);

    // Tài khoản chủ nhiệm
    Route::get('/presidents', [PresidentAccountController::class, 'index'])->name('presidents.index');
    Route::post('/presidents', [PresidentAccountController::class, 'store'])->name('presidents.store');
    Route::post('/presidents/{user}/reset-password', [PresidentAccountController::class, 'resetPassword'])->name('presidents.reset-password');
    Route::delete('/presidents/{user}', [PresidentAccountController::class, 'destroy'])->name('presidents.destroy');

    // Tài khoản phó chủ nhiệm
    Route::get('/vice-presidents', [VicePresidentAccountController::class, 'index'])->name('vice_presidents.index');
    Route::post('/vice-presidents', [VicePresidentAccountController::class, 'store'])->name('vice_presidents.store');
    Route::post('/vice-presidents/{user}/reset-password', [VicePresidentAccountController::class, 'resetPassword'])->name('vice_presidents.reset-password');
    Route::delete('/vice-presidents/{user}', [VicePresidentAccountController::class, 'destroy'])->name('vice_presidents.destroy');
});

// ── API (JSON) – real-time stats ───────────────────────────────────────────────
Route::prefix('api')->name('api.')->middleware('auth')->group(function () {
    Route::get('/stats/dashboard',             [StatsController::class, 'dashboard'])->name('stats.dashboard');
    Route::get('/stats/registrations-by-club', [StatsController::class, 'registrationsByClub'])->name('stats.by-club');
    Route::get('/stats/registrations-timeline',[StatsController::class, 'registrationsTimeline'])->name('stats.timeline');
    Route::get('/stats/pending-count',         [StatsController::class, 'pendingCount'])->name('stats.pending');
});
