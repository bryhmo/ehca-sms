<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AcademicSession;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Redirect to the role-appropriate dashboard view.
     */
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        // Fetch active session and term for display
        $activeSession = AcademicSession::where('is_active', true)->first();
        $activeTerm    = Term::where('is_active', true)->first();

        $data = [
            'user'          => $user,
            'activeSession' => $activeSession,
            'activeTerm'    => $activeTerm,
        ];

        // Add transfer and promotion statistics for admins
        if ($user->hasAnyRole(['super_administrator', 'principal'])) {
            $data['transferStats'] = $this->getTransferStatistics($activeSession?->id);
            $data['promotionStats'] = $this->getPromotionStatistics($activeSession?->id);
            $data['staffStats'] = $this->getStaffStatistics();
            $data['employmentStats'] = $this->getEmploymentStatistics();
            $data['qualificationAnalytics'] = $this->getQualificationAnalytics();
            $data['departmentAnalytics'] = $this->getDepartmentAnalytics();
            $data['staffWidgets'] = $this->getStaffWidgets();
            
            return view('dashboard.admin', $data);
        }

        if ($user->hasAnyRole(['vp_academics', 'vp_administration'])) {
            $data['staffStats'] = $this->getStaffStatistics();
            $data['qualificationAnalytics'] = $this->getQualificationAnalytics();
            $data['departmentAnalytics'] = $this->getDepartmentAnalytics();
            
            return view('dashboard.admin', $data);
        }

        if ($user->hasRole('teacher')) {
            return view('dashboard.teacher', $data);
        }

        if ($user->hasRole('parent')) {
            $data['parentStats'] = $this->getParentStatistics($user);
            return view('dashboard.parent', $data);
        }

        return view('dashboard.default', $data);
    }

    /**
     * Get transfer statistics for the dashboard
     */
    protected function getTransferStatistics(?string $sessionId = null): array
    {
        $query = \App\Models\StudentTransferHistory::query();
        
        if ($sessionId) {
            $query->where('new_session_id', $sessionId);
        }
        
        return [
            'total' => $query->count(),
            'this_session' => $sessionId ? $query->count() : 0,
        ];
    }

    /**
     * Get promotion statistics for the dashboard
     */
    protected function getPromotionStatistics(?string $sessionId = null): array
    {
        $query = \App\Models\PromotionHistory::query();
        
        if ($sessionId) {
            $query->where('academic_session_id', $sessionId);
        }
        
        $promotedCount = (clone $query)->where('promotion_status', \App\Enums\PromotionStatus::Promoted)->count();
        $repeatedCount = (clone $query)->where('promotion_status', \App\Enums\PromotionStatus::Repeated)->count();
        $graduatedCount = (clone $query)->where('promotion_status', \App\Enums\PromotionStatus::Graduated)->count();
        
        return [
            'total' => $query->count(),
            'this_session' => $sessionId ? $query->count() : 0,
            'promoted' => $promotedCount,
            'repeated' => $repeatedCount,
            'graduated' => $graduatedCount,
        ];
    }

    /**
     * Get parent-specific statistics for the dashboard
     */
    protected function getParentStatistics($user): array
    {
        // Load parent accounts with student relationships
        $user->load([
            'parentAccounts.student.currentClassAssignment.classArm.schoolClass',
            'parentAccounts.student.currentClassAssignment.classArm.arm',
            'parentAccounts.student.currentClassAssignment.academicSession',
            'parentAccounts.student.currentClassAssignment.term',
        ]);
        
        $children = $user->parentAccounts->map(fn($pa) => $pa->student);
        
        $totalChildren = $children->count();
        $activeChildren = $children->where('status', \App\Enums\StudentStatus::Active)->count();
        $graduatedChildren = $children->where('status', \App\Enums\StudentStatus::Graduated)->count();
        
        return [
            'total_children' => $totalChildren,
            'active_children' => $activeChildren,
            'graduated_children' => $graduatedChildren,
            'children' => $children,
        ];
    }

    /**
     * Get staff statistics for the dashboard
     */
    protected function getStaffStatistics(): array
    {
        return [
            'total_staff' => \App\Models\StaffProfile::count(),
            'active_staff' => \App\Models\StaffProfile::where('employment_status', \App\Enums\EmploymentStatus::Active)->count(),
            'teaching_staff' => \App\Models\StaffProfile::where('staff_type', \App\Enums\StaffType::Teaching)->count(),
            'non_teaching_staff' => \App\Models\StaffProfile::where('staff_type', \App\Enums\StaffType::NonTeaching)->count(),
            'on_leave' => \App\Models\StaffProfile::where('employment_status', \App\Enums\EmploymentStatus::OnLeave)->count(),
            'suspended' => \App\Models\StaffProfile::where('employment_status', \App\Enums\EmploymentStatus::Suspended)->count(),
            'retired' => \App\Models\StaffProfile::where('employment_status', \App\Enums\EmploymentStatus::Retired)->count(),
            'resigned' => \App\Models\StaffProfile::where('employment_status', \App\Enums\EmploymentStatus::Resigned)->count(),
        ];
    }

    /**
     * Get qualification analytics for the dashboard
     */
    protected function getQualificationAnalytics(): array
    {
        $totalQualifications = \App\Models\StaffQualification::count();
        $staffWithQualifications = \App\Models\StaffProfile::has('qualifications')->count();
        $staffWithoutQualifications = \App\Models\StaffProfile::doesntHave('qualifications')->count();
        
        // Get qualification distribution by type - convert enum to string value
        $qualifications = \App\Models\StaffQualification::all();
        $distributionByType = $qualifications->groupBy(function($qualification) {
            return $qualification->qualification_type->value;
        })->map(function($group) {
            return $group->count();
        })->toArray();
        
        return [
            'total_qualifications' => $totalQualifications,
            'staff_with_qualifications' => $staffWithQualifications,
            'staff_without_qualifications' => $staffWithoutQualifications,
            'distribution_by_type' => $distributionByType,
        ];
    }

    /**
     * Get department analytics for the dashboard
     */
    protected function getDepartmentAnalytics(): array
    {
        $departments = \App\Models\Department::withCount('staffProfiles')->get();
        
        $staffPerDepartment = $departments->pluck('staff_profiles_count', 'name')->toArray();
        $departmentHeadCount = \App\Models\Department::whereNotNull('head_of_department_id')->count();
        
        $largestDepartment = $departments->sortByDesc('staff_profiles_count')->first();
        $smallestDepartment = $departments->where('staff_profiles_count', '>', 0)->sortBy('staff_profiles_count')->first();
        
        return [
            'staff_per_department' => $staffPerDepartment,
            'department_head_count' => $departmentHeadCount,
            'largest_department' => $largestDepartment ? [
                'name' => $largestDepartment->name,
                'staff_count' => $largestDepartment->staff_profiles_count,
            ] : null,
            'smallest_department' => $smallestDepartment ? [
                'name' => $smallestDepartment->name,
                'staff_count' => $smallestDepartment->staff_profiles_count,
            ] : null,
        ];
    }

    /**
     * Get staff dashboard widgets data
     */
    protected function getStaffWidgets(): array
    {
        // Latest staff added (last 5)
        $latestStaff = \App\Models\StaffProfile::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        // Recent promotions (last 5)
        $recentPromotions = \App\Models\EmploymentHistory::with('staffProfile.user')
            ->where('start_date', '>=', now()->subDays(30))
            ->whereHas('staffProfile', function($q) {
                // Check if this is a promotion by comparing with previous employment record
            })
            ->latest('start_date')
            ->take(5)
            ->get();
        
        // Recent department transfers (last 5)
        $recentTransfers = \App\Models\EmploymentHistory::with(['staffProfile.user', 'department'])
            ->where('start_date', '>=', now()->subDays(30))
            ->whereNotNull('remarks')
            ->where('remarks', 'like', '%transfer%')
            ->latest('start_date')
            ->take(5)
            ->get();
        
        // Recent qualification updates (last 5)
        $qualificationUpdates = \App\Models\StaffQualification::with('staffProfile.user')
            ->latest('created_at')
            ->take(5)
            ->get();
        
        return [
            'latest_staff' => $latestStaff,
            'recent_promotions' => $recentPromotions,
            'recent_transfers' => $recentTransfers,
            'qualification_updates' => $qualificationUpdates,
        ];
    }

    /**
     * Get employment statistics for the dashboard
     */
    protected function getEmploymentStatistics(): array
    {
        $activeEmployments = \App\Models\EmploymentHistory::where(function($query) {
            $query->whereNull('end_date')
                  ->orWhere('end_date', '>=', now());
        })->get();
        
        return [
            'total_records' => \App\Models\EmploymentHistory::count(),
            'active_records' => $activeEmployments->count(),
            'full_time' => $activeEmployments->where('employment_type', \App\Enums\EmploymentType::FullTime)->count(),
            'part_time' => $activeEmployments->where('employment_type', \App\Enums\EmploymentType::PartTime)->count(),
            'contract' => $activeEmployments->where('employment_type', \App\Enums\EmploymentType::Contract)->count(),
            'temporary' => $activeEmployments->where('employment_type', \App\Enums\EmploymentType::Temporary)->count(),
        ];
    }
}
