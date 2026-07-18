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
            $data['attendanceStats'] = $this->getAttendanceStatistics();
            $data['examinationStats'] = $this->getExaminationStatistics($activeSession?->id, $activeTerm?->id);
            
            return view('dashboard.admin', $data);
        }

        if ($user->hasAnyRole(['vp_academics', 'vp_administration'])) {
            $data['staffStats'] = $this->getStaffStatistics();
            $data['qualificationAnalytics'] = $this->getQualificationAnalytics();
            $data['departmentAnalytics'] = $this->getDepartmentAnalytics();
            $data['attendanceStats'] = $this->getAttendanceStatistics();
            $data['examinationStats'] = $this->getExaminationStatistics($activeSession?->id, $activeTerm?->id);
            
            return view('dashboard.admin', $data);
        }

        if ($user->hasRole('teacher')) {
            $data['teacherAttendance'] = $this->getTeacherAttendanceData($user);
            return view('dashboard.teacher', $data);
        }

        if ($user->hasRole('parent')) {
            $data['parentStats'] = $this->getParentStatistics($user);
            $data['parentAttendance'] = $this->getParentAttendanceData($user);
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

    /**
     * Get attendance statistics for admin/academic dashboard
     */
    protected function getAttendanceStatistics(): array
    {
        // Today's attendance
        $today = now()->toDateString();
        $todayRecords = \App\Models\AttendanceRecord::whereDate('date', $today)->get();
        
        $todayPresent = $todayRecords->where('status', \App\Enums\AttendanceStatus::Present)->count();
        $todayAbsent = $todayRecords->where('status', \App\Enums\AttendanceStatus::Absent)->count();
        $todayLate = $todayRecords->where('status', \App\Enums\AttendanceStatus::Late)->count();
        $todayExcused = $todayRecords->where('status', \App\Enums\AttendanceStatus::Excused)->count();
        $todayTotal = $todayRecords->count();
        
        $attendanceRate = $todayTotal > 0 
            ? round((($todayPresent + $todayLate) / $todayTotal) * 100, 1) 
            : 0;
        
        // Weekly summary (last 7 days)
        $weekStart = now()->subDays(6)->toDateString();
        $weekRecords = \App\Models\AttendanceRecord::whereBetween('date', [$weekStart, $today])->get();
        
        $weeklyAttendanceRate = $weekRecords->count() > 0 
            ? round((($weekRecords->whereIn('status', [\App\Enums\AttendanceStatus::Present, \App\Enums\AttendanceStatus::Late])->count()) / $weekRecords->count()) * 100, 1) 
            : 0;
        
        // Attendance by class (today)
        $attendanceByClass = \App\Models\ClassArm::with(['schoolClass', 'arm'])
            ->get()
            ->map(function($classArm) use ($today) {
                $records = \App\Models\AttendanceRecord::where('class_arm_id', $classArm->id)
                    ->whereDate('date', $today)
                    ->get();
                
                $total = $records->count();
                $present = $records->where('status', \App\Enums\AttendanceStatus::Present)->count();
                $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                
                return [
                    'class' => $classArm->schoolClass->name->value . ' ' . $classArm->arm->name->value,
                    'present' => $present,
                    'total' => $total,
                    'rate' => $rate,
                ];
            })
            ->filter(fn($item) => $item['total'] > 0)
            ->sortByDesc('rate')
            ->take(10)
            ->values();
        
        return [
            'today_present' => $todayPresent,
            'today_absent' => $todayAbsent,
            'today_late' => $todayLate,
            'today_excused' => $todayExcused,
            'today_total' => $todayTotal,
            'attendance_rate' => $attendanceRate,
            'weekly_rate' => $weeklyAttendanceRate,
            'by_class' => $attendanceByClass,
        ];
    }

    /**
     * Get attendance data for teacher dashboard
     */
    protected function getTeacherAttendanceData($user): array
    {
        $today = now()->toDateString();
        
        // Get classes assigned to this teacher
        $assignedClasses = \App\Models\ClassArmTeacher::where('teacher_user_id', $user->id)
            ->with(['classArm.schoolClass', 'classArm.arm'])
            ->get();
        
        // Check which classes need attendance for today
        $classesRequiringAttendance = $assignedClasses->filter(function($assignment) use ($today) {
            $hasAttendance = \App\Models\AttendanceRecord::where('class_arm_id', $assignment->class_arm_id)
                ->whereDate('date', $today)
                ->exists();
            
            return !$hasAttendance;
        })->map(function($assignment) {
            return [
                'id' => $assignment->class_arm_id,
                'name' => $assignment->classArm->schoolClass->name->value . ' ' . $assignment->classArm->arm->name->value,
            ];
        });
        
        // Today's attendance summary for teacher's classes
        $todayRecords = \App\Models\AttendanceRecord::whereIn('class_arm_id', $assignedClasses->pluck('class_arm_id'))
            ->whereDate('date', $today)
            ->get();
        
        return [
            'classes_requiring_attention' => $classesRequiringAttendance->values(),
            'today_present' => $todayRecords->where('status', \App\Enums\AttendanceStatus::Present)->count(),
            'today_absent' => $todayRecords->where('status', \App\Enums\AttendanceStatus::Absent)->count(),
            'today_late' => $todayRecords->where('status', \App\Enums\AttendanceStatus::Late)->count(),
            'today_total' => $todayRecords->count(),
        ];
    }

    /**
     * Get attendance data for parent dashboard
     */
    protected function getParentAttendanceData($user): array
    {
        // Get all children
        $children = $user->parentAccounts->map(fn($pa) => $pa->student);
        
        $childrenAttendance = $children->map(function($child) {
            $records = $child->attendanceRecords;
            $total = $records->count();
            
            $present = $records->where('status', \App\Enums\AttendanceStatus::Present)->count();
            $late = $records->where('status', \App\Enums\AttendanceStatus::Late)->count();
            
            $attendanceRate = $total > 0 
                ? round((($present + $late) / $total) * 100, 1) 
                : 0;
            
            // Recent absences (last 5)
            $recentAbsences = $child->attendanceRecords()
                ->where('status', \App\Enums\AttendanceStatus::Absent)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();
            
            return [
                'student_id' => $child->id,
                'student_name' => $child->full_name,
                'attendance_rate' => $attendanceRate,
                'total_days' => $total,
                'present' => $present,
                'absent' => $records->where('status', \App\Enums\AttendanceStatus::Absent)->count(),
                'late' => $late,
                'recent_absences' => $recentAbsences,
            ];
        });
        
        // Recent attendance records across all children (last 10)
        $recentRecords = \App\Models\AttendanceRecord::whereIn('student_id', $children->pluck('id'))
            ->with(['student', 'classArm.schoolClass', 'classArm.arm'])
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
        
        return [
            'children_attendance' => $childrenAttendance,
            'recent_records' => $recentRecords,
        ];
    }

    /**
     * Get examination statistics for the dashboard
     */
    protected function getExaminationStatistics(?string $sessionId = null, ?string $termId = null): array
    {
        $query = \App\Models\Examination::query();
        
        if ($sessionId) {
            $query->where('academic_session_id', $sessionId);
        }
        
        if ($termId) {
            $query->where('term_id', $termId);
        }
        
        $totalExaminations = $query->count();
        $publishedExaminations = (clone $query)->where('is_published', true)->count();
        $unpublishedExaminations = (clone $query)->where('is_published', false)->count();
        
        // Get scheduled examinations
        $examinationIds = $query->pluck('id');
        $totalSchedules = \App\Models\ExaminationSchedule::whereIn('examination_id', $examinationIds)->count();
        
        // Get upcoming examinations (scheduled in the future)
        $upcomingExams = \App\Models\ExaminationSchedule::whereIn('examination_id', $examinationIds)
            ->where('scheduled_date', '>=', now())
            ->orderBy('scheduled_date')
            ->with(['examination', 'subject', 'classArm.schoolClass', 'classArm.arm'])
            ->take(5)
            ->get()
            ->map(function($schedule) {
                return [
                    'exam_name' => $schedule->examination->name,
                    'subject' => $schedule->subject->name,
                    'class' => $schedule->classArm->schoolClass->name->value . ' ' . $schedule->classArm->arm->name->value,
                    'date' => $schedule->scheduled_date,
                    'time' => \Carbon\Carbon::parse($schedule->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($schedule->end_time)->format('H:i'),
                ];
            });
        
        // Assessment configurations count
        $assessmentConfigQuery = \App\Models\AssessmentConfiguration::query();
        
        if ($sessionId) {
            $assessmentConfigQuery->where('academic_session_id', $sessionId);
        }
        
        if ($termId) {
            $assessmentConfigQuery->where('term_id', $termId);
        }
        
        $totalAssessmentConfigs = $assessmentConfigQuery->count();
        
        return [
            'total_examinations' => $totalExaminations,
            'published_examinations' => $publishedExaminations,
            'unpublished_examinations' => $unpublishedExaminations,
            'total_schedules' => $totalSchedules,
            'upcoming_exams' => $upcomingExams,
            'assessment_configurations' => $totalAssessmentConfigs,
        ];
    }
}
