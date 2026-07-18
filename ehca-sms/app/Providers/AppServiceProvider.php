<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\AttendanceRecord;
use App\Models\EmploymentHistory;
use App\Models\ExaminationScore;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PromotionRecord;
use App\Models\ReportCard;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\User;
use App\Policies\AnnouncementPolicy;
use App\Policies\AttendanceRecordPolicy;
use App\Policies\EmploymentHistoryPolicy;
use App\Policies\ExaminationScorePolicy;
use App\Policies\InvoicePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PromotionPolicy;
use App\Policies\ReportCardPolicy;
use App\Policies\ScorePolicy;
use App\Policies\StaffPolicy;
use App\Policies\StaffProfilePolicy;
use App\Policies\StudentPolicy;
use App\Services\AuditService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind AuditService as a singleton
        $this->app->singleton(AuditService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // -----------------------------------------------------------------------
        // Route Model Bindings
        // -----------------------------------------------------------------------
        // {score} is used by submit, approve, return-to-draft routes
        Route::bind('score', function (string $value) {
            return ExaminationScore::findOrFail($value);
        });
        // {examination_score} is used by the resource routes (update, destroy, show, edit)
        Route::bind('examination_score', function (string $value) {
            return ExaminationScore::findOrFail($value);
        });
        
        // -----------------------------------------------------------------------
        // Register Policies
        // -----------------------------------------------------------------------
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(User::class, StaffPolicy::class);
        Gate::policy(StaffProfile::class, StaffProfilePolicy::class);
        Gate::policy(StudentScore::class, ScorePolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(ReportCard::class, ReportCardPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
        Gate::policy(AttendanceRecord::class, AttendanceRecordPolicy::class);
        Gate::policy(PromotionRecord::class, PromotionPolicy::class);
        Gate::policy(EmploymentHistory::class, EmploymentHistoryPolicy::class);
        Gate::policy(ExaminationScore::class, ExaminationScorePolicy::class);

        // -----------------------------------------------------------------------
        // Define Gates
        // -----------------------------------------------------------------------
        Gate::define('access-admin-panel', function (User $user): bool {
            return $user->hasRole('super_administrator');
        });

        Gate::define('manage-academic-settings', function (User $user): bool {
            return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics']);
        });

        Gate::define('view-financial-reports', function (User $user): bool {
            return $user->hasAnyRole(['super_administrator', 'principal', 'bursar']);
        });

        Gate::define('manage-library', function (User $user): bool {
            return $user->hasAnyRole(['super_administrator', 'principal', 'vp_administration']);
        });
    }
}
