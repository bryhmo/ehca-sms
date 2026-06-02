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
            'teaching_staff' => \App\Models\StaffProfile::where('staff_type', 'Teaching')->count(),
            'non_teaching_staff' => \App\Models\StaffProfile::where('staff_type', 'Non-Teaching')->count(),
        ];
    }
}
