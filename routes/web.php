<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(match (auth()->user()->role) {
            'admin' => 'admin.dashboard',
            'guru_bk' => 'guru.dashboard',
            'siswa' => 'student.dashboard',
        })
        : view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/classes', [AdminController::class, 'classes'])->name('classes');
    Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
    Route::get('/questionnaires', [AdminController::class, 'questionnaires'])->name('questionnaires');
    Route::post('/questionnaires', [AdminController::class, 'storeQuestionnaire'])->name('questionnaires.store');
});

Route::redirect('/dashboard/admin', '/admin/dashboard');

Route::middleware(['auth', 'role:guru_bk'])->prefix('guru-bk')->name('guru.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');
    Route::get('/konseli', [CounselingController::class, 'students'])->name('students');
    Route::get('/deteksi-dini', [CounselingController::class, 'screenings'])->name('screenings');
    Route::get('/appointments', [CounselingController::class, 'appointments'])->name('appointments');
    Route::patch('/appointments/{appointment}', [CounselingController::class, 'updateAppointment'])->name('appointments.update');
    Route::post('/appointments/{appointment}/complete', [CounselingController::class, 'complete'])->name('appointments.complete');
    Route::get('/laporan', [CounselingController::class, 'reports'])->name('reports');
});

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::post('/screening', [StudentController::class, 'submitScreening'])->name('screening.store');
    Route::post('/appointments', [StudentController::class, 'storeAppointment'])->name('appointments.store');
});

Route::redirect('/dashboard/guru-bk', '/guru-bk/dashboard');
Route::redirect('/dashboard/siswa', '/siswa/dashboard');
