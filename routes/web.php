<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\StudentAuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Student\{
    StudentDashboardController,
    StudentReportController,
    StudentSettingsController,
    StudentSubmissionController
};

use App\Http\Controllers\Admin\{
    AdminDashboardController,
    AdminReportController,
    AdminStudentController,
    AdminSubscriptionController
};
// Home Route
Route::get('/', fn() => view('home'))->name('home');
Route::get('portal', function () {
    if (auth()->check()) {
        return auth()->user()->role->name === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }
    return view('auth.portal');
})->name('portal');

// Student Routes
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('student.dashboard');
    });
    // Public Student Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [StudentAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [StudentAuthController::class, 'login']);
        Route::get('register', [StudentAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [StudentAuthController::class, 'register']);
    });
    // Authenticated Student Routes
    Route::middleware(['auth', 'role:student'])->group(function () {
        Route::get('dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('scan', [StudentSubmissionController::class, 'create'])->name('scan');
        Route::post('scan', [StudentSubmissionController::class, 'store']);
        Route::get('reports', [StudentReportController::class, 'index'])->name('reports');
        Route::get('reports/{report}', [StudentReportController::class, 'show'])->name('reports.show');
        Route::get('settings', [StudentSettingsController::class, 'index'])->name('settings');
        Route::post('settings', [StudentSettingsController::class, 'update']);
        Route::post('logout', [StudentAuthController::class, 'logout'])->name('logout');
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {

   Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    // Public Admin Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login']);
        Route::get('register', [AdminAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [AdminAuthController::class, 'register']);
    });
    // Authenticated Admin Routes
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('students', [AdminStudentController::class, 'index'])->name('students.index');
        Route::get('students/{student}/edit', [AdminStudentController::class, 'edit'])->name('students.edit');
        Route::put('students/{student}', [AdminStudentController::class, 'update'])->name('students.update');
        Route::patch('students/{student}/toggle-status', [AdminStudentController::class, 'toggleStatus'])->name('students.toggle-status');
        Route::resource('reports', AdminReportController::class)->only(['index', 'update', 'show']);
        Route::resource('subscriptions', AdminSubscriptionController::class)->only(['index']);
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
