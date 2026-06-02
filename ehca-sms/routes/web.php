<?php

use App\Http\Controllers\Academic\ClassArmSubjectController;
use App\Http\Controllers\Academic\TeacherSubjectController;
use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\ClassArmController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StaffProfileController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────────────────────
// Public routes
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('landing');
})->name('home');

// ─────────────────────────────────────────────────────────────────────────────
// Breeze Auth routes
// ─────────────────────────────────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─────────────────────────────────────────────────────────────────────────────
// Dashboard — role-aware redirect
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'account.active'])
    ->name('dashboard');

// ─────────────────────────────────────────────────────────────────────────────
// Profile routes (Breeze)
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Change password
    Route::get('/password/change', [ChangePasswordController::class, 'show'])->name('password.change');
    Route::post('/password/change', [ChangePasswordController::class, 'update'])->name('password.change.update');
});

// ─────────────────────────────────────────────────────────────────────────────
// Admin routes — Super Administrator only
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:super_administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // User management
        Route::post('/users/{user}/unlock', [\App\Http\Controllers\Admin\UserManagementController::class, 'unlock'])
            ->name('users.unlock');
        Route::post('/users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleActive'])
            ->name('users.toggle-active');

        // Placeholder for Phase 3+ admin routes
        Route::get('/', function () {
            return view('dashboard.admin');
        })->name('index');

        // Academic Sessions
        Route::resource('sessions', AcademicSessionController::class);
        Route::post('sessions/{session}/activate', [AcademicSessionController::class, 'activate'])->name('sessions.activate');
        Route::post('sessions/{session}/deactivate', [AcademicSessionController::class, 'deactivate'])->name('sessions.deactivate');

        // Terms
        Route::resource('terms', TermController::class);
        Route::post('terms/{term}/activate', [TermController::class, 'activate'])->name('terms.activate');
        Route::post('terms/{term}/deactivate', [TermController::class, 'deactivate'])->name('terms.deactivate');

        // School Classes
        Route::get('classes', [SchoolClassController::class, 'index'])->name('classes.index');

        // Class Arms
        Route::resource('class-arms', ClassArmController::class)->only(['index', 'store', 'destroy']);
        Route::post('class-arms/{classArm}/assign-teacher', [ClassArmController::class, 'assignTeacher'])->name('class-arms.assign-teacher');

        // Subjects
        Route::resource('subjects', SubjectController::class);
        Route::post('subjects/{subject}/toggle-active', [SubjectController::class, 'toggleActive'])->name('subjects.toggle-active');

        // Departments
        Route::resource('departments', DepartmentController::class);

        // Staff Profiles
        Route::resource('staff-profiles', StaffProfileController::class);

        // Students & Admissions
        Route::resource('admissions', AdmissionController::class);
    });

// Status change route — Super Admin & Principal
Route::middleware(['auth', 'account.active', 'role:super_administrator|principal'])
    ->name('admin.')
    ->group(function () {
        Route::post('admin/admissions/{admission}/change-status', [AdmissionController::class, 'changeStatus'])->name('admissions.change-status');
        
        // Student Transfers
        Route::get('admin/students/{student}/transfer', [\App\Http\Controllers\Admin\StudentTransferController::class, 'create'])->name('students.transfer.create');
        Route::post('admin/students/{student}/transfer', [\App\Http\Controllers\Admin\StudentTransferController::class, 'store'])->name('students.transfer.store');
        Route::get('admin/transfers', [\App\Http\Controllers\Admin\StudentTransferController::class, 'index'])->name('transfers.index');
        
        // Student Promotions
        Route::get('admin/students/{student}/promote', [\App\Http\Controllers\Admin\StudentPromotionController::class, 'create'])->name('students.promote.create');
        Route::post('admin/students/{student}/promote', [\App\Http\Controllers\Admin\StudentPromotionController::class, 'store'])->name('students.promote.store');
        Route::get('admin/promotions', [\App\Http\Controllers\Admin\StudentPromotionController::class, 'index'])->name('promotions.index');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Principal routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:principal|super_administrator'])
    ->prefix('principal')
    ->name('principal.')
    ->group(function () {
        Route::get('/', function () {
            return view('dashboard.admin');
        })->name('index');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Parent routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        // Parent Profile
        Route::get('/profile', [\App\Http\Controllers\Parent\ParentController::class, 'profile'])->name('profile');
        Route::get('/profile/edit', [\App\Http\Controllers\Parent\ParentController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Parent\ParentController::class, 'update'])->name('profile.update');
        
        // Children Management
        Route::get('/children', [\App\Http\Controllers\Parent\ParentController::class, 'children'])->name('children');
        Route::get('/children/{student}', [\App\Http\Controllers\Parent\ParentController::class, 'showChild'])->name('children.show');
    });

// ─────────────────────────────────────────────────────────────────────────────
// VP Academics routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:vp_academics|super_administrator'])
    ->prefix('academic')
    ->name('academic.')
    ->group(function () {
        Route::get('/', function () {
            return view('dashboard.academic');
        })->name('index');

        // Class-Arm Subject Assignments
        Route::resource('class-arm-subjects', ClassArmSubjectController::class)->only(['index', 'store', 'destroy']);
        Route::post('class-arm-subjects/bulk', [ClassArmSubjectController::class, 'bulkStore'])->name('class-arm-subjects.bulk');

        // Teacher Subject Assignments
        Route::resource('teacher-subjects', TeacherSubjectController::class)->only(['index', 'store', 'destroy']);
    });

// ─────────────────────────────────────────────────────────────────────────────
// Bursar / Finance routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:bursar|super_administrator'])
    ->prefix('finance')
    ->name('finance.')
    ->group(function () {
        Route::get('/', function () {
            return view('dashboard.finance');
        })->name('index');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Teacher routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:teacher|super_administrator'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/', function () {
            return view('dashboard.teacher');
        })->name('index');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Parent routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        Route::get('/', function () {
            return view('dashboard.parent');
        })->name('index');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Error pages (accessible without auth for display purposes)
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/403', function () {
    return response()->view('errors.403', [
        'requiredRole' => session('required_role'),
    ], 403);
})->name('errors.403');
