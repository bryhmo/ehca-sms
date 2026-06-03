<?php

namespace App\Services;

use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use Illuminate\Support\Facades\DB;

class EmploymentHistoryService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Create a new employment history record
     */
    public function createEmploymentRecord(array $employmentData): EmploymentHistory
    {
        return DB::transaction(function () use ($employmentData) {
            $employment = EmploymentHistory::create([
                'staff_profile_id' => $employmentData['staff_profile_id'],
                'position' => $employmentData['position'],
                'employment_type' => $employmentData['employment_type'],
                'employment_grade' => $employmentData['employment_grade'] ?? null,
                'salary_grade' => $employmentData['salary_grade'] ?? null,
                'department_id' => $employmentData['department_id'],
                'start_date' => $employmentData['start_date'],
                'end_date' => $employmentData['end_date'] ?? null,
                'remarks' => $employmentData['remarks'] ?? null,
            ]);

            // Audit log
            $this->audit->log('employment_created', $employment, [], [
                'staff_profile_id' => $employmentData['staff_profile_id'],
                'position' => $employmentData['position'],
                'department_id' => $employmentData['department_id'],
                'employment_type' => $employmentData['employment_type'],
                'start_date' => $employmentData['start_date'],
            ]);

            return $employment->load(['staffProfile', 'department']);
        });
    }

    /**
     * Update existing employment history record
     */
    public function updateEmploymentRecord(
        EmploymentHistory $employment,
        array $employmentData
    ): EmploymentHistory {
        return DB::transaction(function () use ($employment, $employmentData) {
            $oldData = [
                'position' => $employment->position,
                'department_id' => $employment->department_id,
                'employment_type' => $employment->employment_type,
                'start_date' => $employment->start_date->format('Y-m-d'),
                'end_date' => $employment->end_date?->format('Y-m-d'),
            ];

            $employment->update([
                'position' => $employmentData['position'],
                'employment_type' => $employmentData['employment_type'],
                'employment_grade' => $employmentData['employment_grade'] ?? null,
                'salary_grade' => $employmentData['salary_grade'] ?? null,
                'department_id' => $employmentData['department_id'],
                'start_date' => $employmentData['start_date'],
                'end_date' => $employmentData['end_date'] ?? null,
                'remarks' => $employmentData['remarks'] ?? null,
            ]);

            $newData = [
                'position' => $employment->position,
                'department_id' => $employment->department_id,
                'employment_type' => $employment->employment_type,
                'start_date' => $employment->start_date->format('Y-m-d'),
                'end_date' => $employment->end_date?->format('Y-m-d'),
            ];

            // Audit log
            $this->audit->log('employment_updated', $employment, $oldData, $newData);

            return $employment->fresh(['staffProfile', 'department']);
        });
    }

    /**
     * Delete employment history record
     */
    public function deleteEmploymentRecord(EmploymentHistory $employment): void
    {
        DB::transaction(function () use ($employment) {
            $employmentData = [
                'staff_profile_id' => $employment->staff_profile_id,
                'position' => $employment->position,
                'department_id' => $employment->department_id,
                'start_date' => $employment->start_date->format('Y-m-d'),
                'end_date' => $employment->end_date?->format('Y-m-d'),
            ];

            $employment->delete();

            // Audit log
            $this->audit->log('employment_deleted', $employment, $employmentData, []);
        });
    }

    /**
     * Record a promotion (position change)
     */
    public function recordPromotion(
        StaffProfile $staffProfile,
        string $newPosition,
        string $employmentType,
        ?string $employmentGrade,
        ?string $salaryGrade,
        string $startDate,
        ?string $remarks = null
    ): EmploymentHistory {
        return DB::transaction(function () use (
            $staffProfile,
            $newPosition,
            $employmentType,
            $employmentGrade,
            $salaryGrade,
            $startDate,
            $remarks
        ) {
            // Get current active employment record
            $currentEmployment = $staffProfile->employmentHistory()
                ->whereNull('end_date')
                ->orWhere('end_date', '>=', now())
                ->latest('start_date')
                ->first();

            $oldPosition = $currentEmployment?->position ?? 'N/A';
            $currentDepartmentId = $currentEmployment?->department_id ?? $staffProfile->department_id;

            // Close current employment record if exists
            if ($currentEmployment) {
                $currentEmployment->update([
                    'end_date' => now()->subDay(),
                ]);
            }

            // Create new employment record with promotion
            $newEmployment = EmploymentHistory::create([
                'staff_profile_id' => $staffProfile->id,
                'position' => $newPosition,
                'employment_type' => $employmentType,
                'employment_grade' => $employmentGrade,
                'salary_grade' => $salaryGrade,
                'department_id' => $currentDepartmentId,
                'start_date' => $startDate,
                'end_date' => null,
                'remarks' => $remarks ?? "Promoted from {$oldPosition} to {$newPosition}",
            ]);

            // Audit log
            $this->audit->log('promotion_recorded', $newEmployment, [
                'old_position' => $oldPosition,
            ], [
                'new_position' => $newPosition,
                'promotion_date' => $startDate,
            ]);

            return $newEmployment->load(['staffProfile', 'department']);
        });
    }

    /**
     * Record a department transfer
     */
    public function recordDepartmentTransfer(
        StaffProfile $staffProfile,
        string $newDepartmentId,
        string $startDate,
        ?string $remarks = null
    ): EmploymentHistory {
        return DB::transaction(function () use ($staffProfile, $newDepartmentId, $startDate, $remarks) {
            // Get current active employment record
            $currentEmployment = $staffProfile->employmentHistory()
                ->whereNull('end_date')
                ->orWhere('end_date', '>=', now())
                ->latest('start_date')
                ->first();

            $oldDepartmentId = $currentEmployment?->department_id ?? $staffProfile->department_id;
            $currentPosition = $currentEmployment?->position ?? $staffProfile->designation;
            $currentEmploymentType = $currentEmployment?->employment_type ?? 'Full Time';
            $currentEmploymentGrade = $currentEmployment?->employment_grade;
            $currentSalaryGrade = $currentEmployment?->salary_grade;

            // Close current employment record if exists
            if ($currentEmployment) {
                $currentEmployment->update([
                    'end_date' => now()->subDay(),
                ]);
            }

            // Create new employment record with new department
            $newEmployment = EmploymentHistory::create([
                'staff_profile_id' => $staffProfile->id,
                'position' => $currentPosition,
                'employment_type' => $currentEmploymentType,
                'employment_grade' => $currentEmploymentGrade,
                'salary_grade' => $currentSalaryGrade,
                'department_id' => $newDepartmentId,
                'start_date' => $startDate,
                'end_date' => null,
                'remarks' => $remarks ?? 'Department transfer',
            ]);

            // Update staff profile's current department
            $staffProfile->update([
                'department_id' => $newDepartmentId,
            ]);

            // Audit log
            $this->audit->log('department_transfer_recorded', $newEmployment, [
                'old_department_id' => $oldDepartmentId,
            ], [
                'new_department_id' => $newDepartmentId,
                'transfer_date' => $startDate,
            ]);

            return $newEmployment->load(['staffProfile', 'department']);
        });
    }

    /**
     * Get employment statistics for dashboard
     */
    public function getEmploymentStatistics(): array
    {
        // Get active employment records (no end_date or end_date in future)
        $activeEmployments = EmploymentHistory::whereNull('end_date')
            ->orWhere('end_date', '>=', now())
            ->get();

        return [
            'total_records' => EmploymentHistory::count(),
            'active_records' => $activeEmployments->count(),
            'full_time' => $activeEmployments->where('employment_type', 'Full Time')->count(),
            'part_time' => $activeEmployments->where('employment_type', 'Part Time')->count(),
            'contract' => $activeEmployments->where('employment_type', 'Contract')->count(),
            'temporary' => $activeEmployments->where('employment_type', 'Temporary')->count(),
            'total_departments' => $activeEmployments->pluck('department_id')->unique()->count(),
        ];
    }
}
