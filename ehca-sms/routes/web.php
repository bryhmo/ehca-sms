<?php

use App\Http\Controllers\Academic\AssessmentConfigurationController;
use App\Http\Controllers\Academic\AttendanceController;
use App\Http\Controllers\Academic\ClassArmSubjectController;
use App\Http\Controllers\Academic\ExaminationController;
use App\Http\Controllers\Academic\ExaminationScheduleController;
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
        
        // Staff Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('staff-directory/{format?}', [\App\Http\Controllers\Admin\StaffReportController::class, 'staffDirectory'])
                ->name('staff-directory')
                ->where('format', 'pdf|excel');
            Route::get('department-report/{format?}', [\App\Http\Controllers\Admin\StaffReportController::class, 'departmentReport'])
                ->name('department')
                ->where('format', 'pdf|excel');
            Route::get('employment-report/{format?}', [\App\Http\Controllers\Admin\StaffReportController::class, 'employmentReport'])
                ->name('employment')
                ->where('format', 'pdf|excel');
            Route::get('qualification-report/{format?}', [\App\Http\Controllers\Admin\StaffReportController::class, 'qualificationReport'])
                ->name('qualification')
                ->where('format', 'pdf|excel');
        });
    });

// ─────────────────────────────────────────────────────────────────────────────
// Employment History routes — Super Admin, Principal, VP Academics
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:super_administrator|principal|vp_academics'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('employment-history', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'index'])->name('employment-history.index');
        Route::get('employment-history/create', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'create'])->name('employment-history.create');
        Route::post('employment-history', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'store'])->name('employment-history.store');
        Route::get('employment-history/{employmentHistory}/edit', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'edit'])->name('employment-history.edit');
        Route::put('employment-history/{employmentHistory}', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'update'])->name('employment-history.update');
        Route::delete('employment-history/{employmentHistory}', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'destroy'])->name('employment-history.destroy');
        
        // Staff Qualifications — Principal can manage qualifications
        Route::get('qualifications', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'index'])->name('qualifications.index');
        Route::get('qualifications/create', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'create'])->name('qualifications.create');
        Route::post('qualifications', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'store'])->name('qualifications.store');
        Route::get('qualifications/{qualification}/edit', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'edit'])->name('qualifications.edit');
        Route::put('qualifications/{qualification}', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'update'])->name('qualifications.update');
        Route::delete('qualifications/{qualification}', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'destroy'])->name('qualifications.destroy');
        Route::get('qualifications/{qualification}/download', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'downloadCertificate'])->name('qualifications.download');
        Route::delete('qualifications/{qualification}/certificate', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'deleteCertificate'])->name('qualifications.certificate.delete');
    });

// Employment History — Show route accessible by Teachers too (policy enforces own records only)
// Staff Qualifications — Show route accessible by Teachers too (policy enforces own records only)
Route::middleware(['auth', 'account.active', 'role:super_administrator|principal|vp_academics|teacher'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('employment-history/{employmentHistory}', [\App\Http\Controllers\Admin\EmploymentHistoryController::class, 'show'])->name('employment-history.show');
        Route::get('qualifications/{qualification}', [\App\Http\Controllers\Admin\StaffQualificationController::class, 'show'])->name('qualifications.show');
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
        
        // Staff Status Management — Super Admin & Principal only
        Route::post('admin/staff-profiles/{staffProfile}/status', [\App\Http\Controllers\Admin\StaffStatusController::class, 'store'])->name('staff-profiles.status.store');
        Route::get('admin/staff-profiles/{staffProfile}/status-history', [\App\Http\Controllers\Admin\StaffStatusController::class, 'history'])->name('staff-profiles.status.history');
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
        
        // Examination Management
        Route::resource('examinations', ExaminationController::class);
        Route::post('examinations/{examination}/publish', [ExaminationController::class, 'publish'])->name('examinations.publish');
        Route::post('examinations/{examination}/unpublish', [ExaminationController::class, 'unpublish'])->name('examinations.unpublish');
        
        // Examination Schedules
        Route::post('examinations/{examination}/schedules', [ExaminationScheduleController::class, 'store'])->name('examinations.schedules.store');
        Route::put('examinations/{examination}/schedules/{schedule}', [ExaminationScheduleController::class, 'update'])->name('examinations.schedules.update');
        Route::delete('examinations/{examination}/schedules/{schedule}', [ExaminationScheduleController::class, 'destroy'])->name('examinations.schedules.destroy');
        
        // Examination Scores - Approval and Analytics
        Route::post('examination-scores/bulk-approve', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'bulkApprove'])->name('examination-scores.bulk-approve');
        Route::post('examination-scores/{score}/approve', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'approve'])->name('examination-scores.approve');
        Route::post('examination-scores/{score}/return-to-draft', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'returnToDraft'])->name('examination-scores.return-to-draft');
        Route::get('examinations/{examination}/analytics', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'analytics'])->name('examinations.analytics');
        Route::get('examination-scores/subject-stats', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'subjectStats'])->name('examination-scores.subject-stats');
        
        // Assessment Configurations
        Route::resource('assessment-configurations', AssessmentConfigurationController::class);
    });

// ─────────────────────────────────────────────────────────────────────────────
// Examination Scores — Teachers, VP Academics, Principal, Super Admin
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:super_administrator|principal|vp_academics|teacher'])
    ->prefix('academic')
    ->name('academic.')
    ->group(function () {
        // Examination Scores CRUD
        Route::resource('examination-scores', \App\Http\Controllers\Academic\ExaminationScoreController::class)
            ->parameters(['examination-scores' => 'score']);
        Route::post('examination-scores/{score}/submit', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'submit'])->name('examination-scores.submit');
        Route::post('examination-scores/bulk-submit', [\App\Http\Controllers\Academic\ExaminationScoreController::class, 'bulkSubmit'])->name('examination-scores.bulk-submit');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Attendance routes — Super Admin, Principal, VP Academics, Teachers
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:super_administrator|principal|vp_academics|teacher'])
    ->prefix('academic')
    ->name('academic.')
    ->group(function () {
        // Attendance Management
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance/bulk', [AttendanceController::class, 'storeBulk'])->name('attendance.bulk');
        Route::get('attendance/class/{classArm}/stats', [AttendanceController::class, 'classStats'])->name('attendance.class-stats');
        Route::get('attendance/student/{student}/history', [AttendanceController::class, 'studentHistory'])->name('attendance.student-history');
        Route::delete('attendance/{attendanceRecord}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Parent Attendance View — Read-only access for linked children
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'account.active', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        Route::get('children/{student}/attendance', [AttendanceController::class, 'studentHistory'])->name('children.attendance');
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
