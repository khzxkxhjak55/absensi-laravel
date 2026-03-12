<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('intro');
})->name('intro');

Route::get('/i', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    $role = Auth::user()->role;
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    Route::get('/report', [AdminController::class, 'report'])->name('report');
    Route::get('/report/export', [AdminController::class, 'exportReport'])->name('report.export');
    Route::delete('/report/{detail}', [AdminController::class, 'destroyDetail'])->name('report.destroy');
    
    // Classes
    // Classes
    Route::resource('classes', \App\Http\Controllers\ClassController::class)->parameters(['classes' => 'school_class']);
    
    // Subjects
    Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
    
    // Academic (Assignments)
    Route::get('/academic', [\App\Http\Controllers\AcademicController::class, 'index'])->name('academic.index');
    Route::get('/academic/create', [\App\Http\Controllers\AcademicController::class, 'create'])->name('academic.create');
    Route::post('/academic', [\App\Http\Controllers\AcademicController::class, 'store'])->name('academic.store');
    Route::delete('/academic/{id}', [\App\Http\Controllers\AcademicController::class, 'destroy'])->name('academic.destroy');
    // Locations (GPS)
    Route::resource('locations', LocationController::class);

    // Assessment Categories
    Route::get('/assessments/categories', [\App\Http\Controllers\AssessmentController::class, 'categories'])->name('assessments.categories');
    Route::post('/assessments/categories', [\App\Http\Controllers\AssessmentController::class, 'storeCategory'])->name('assessments.categories.store');
    Route::put('/assessments/categories/{category}', [\App\Http\Controllers\AssessmentController::class, 'updateCategory'])->name('assessments.categories.update');
    Route::delete('/assessments/categories/{category}', [\App\Http\Controllers\AssessmentController::class, 'destroyCategory'])->name('assessments.categories.destroy');
    Route::get('/assessments/report/{siswa}', [\App\Http\Controllers\AssessmentController::class, 'report'])->name('assessments.report');
    Route::get('/assessments/recap', [\App\Http\Controllers\AssessmentController::class, 'recap'])->name('assessments.recap');
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::get('/classes', [GuruController::class, 'classes'])->name('classes.index');
    Route::get('/classes/{schoolClass}', [GuruController::class, 'showClass'])->name('classes.show');
    Route::get('/history', [GuruController::class, 'history'])->name('history');
    Route::get('/attendance/create/{schoolClass}/{subject}', [GuruController::class, 'createAttendance'])->name('attendance.create');
    Route::post('/attendance/store', [GuruController::class, 'storeAttendance'])->name('attendance.store');
    Route::get('/attendance/qr/{schoolClass}/{subject}', [GuruController::class, 'showQr'])->name('attendance.qr');
    Route::get('/attendance/qr/rotate/{attendance}', [GuruController::class, 'rotateQrToken'])->name('attendance.qr.rotate');
    Route::get('/history/{attendance}/export', [GuruController::class, 'export'])->name('history.export');
    Route::get('/history/export/all', [GuruController::class, 'exportHistory'])->name('history.export_all');
    Route::get('/history/{attendance}', [GuruController::class, 'showAttendanceDetail'])->name('history.show');
    
    // Session Lifecycle Management
    Route::post('/attendance/{attendance}/start', [GuruController::class, 'startSession'])->name('attendance.start');
    Route::post('/attendance/{attendance}/end', [GuruController::class, 'endSession'])->name('attendance.end');
    Route::post('/attendance/{attendance}/reopen', [GuruController::class, 'reopenSession'])->name('attendance.reopen');

    // Student Assessments
    Route::get('/assessments', [\App\Http\Controllers\AssessmentController::class, 'selectStudent'])->name('assessments.index');
    Route::get('/assessments/create/{siswa}', [\App\Http\Controllers\AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/assessments/store', [\App\Http\Controllers\AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/edit/{assessment}', [\App\Http\Controllers\AssessmentController::class, 'edit'])->name('assessments.edit');
    Route::put('/assessments/update/{assessment}', [\App\Http\Controllers\AssessmentController::class, 'update'])->name('assessments.update');
    Route::get('/assessments/report/{siswa}', [\App\Http\Controllers\AssessmentController::class, 'report'])->name('assessments.report');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/history', [SiswaController::class, 'history'])->name('history');
    Route::get('/schedules', [SiswaController::class, 'schedules'])->name('schedules');
    Route::get('/scan', [SiswaController::class, 'scan'])->name('scan');
    Route::get('/mark/{attendance}', [SiswaController::class, 'mark'])
        ->middleware('throttle:attendance-scan')
        ->name('attendance.mark');

    // My Assessment Report
    Route::get('/assessments/report', [\App\Http\Controllers\AssessmentController::class, 'report'])->name('assessments.report');
});

Route::get('lang/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

require __DIR__.'/auth.php';
