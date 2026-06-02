<?php

namespace App\Services;

use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StudentStatusService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Valid status transitions
     */
    protected array $validTransitions = [
        StudentStatus::Active->value => [
            StudentStatus::Suspended->value,
            StudentStatus::Withdrawn->value,
            StudentStatus::Transferred->value,
            StudentStatus::Graduated->value,
        ],
        StudentStatus::Suspended->value => [
            StudentStatus::Active->value,
            StudentStatus::Withdrawn->value,
        ],
        // Terminal statuses cannot transition
        StudentStatus::Withdrawn->value => [],
        StudentStatus::Transferred->value => [],
        StudentStatus::Graduated->value => [],
    ];

    /**
     * Change student status with validation
     */
    public function changeStatus(
        Student $student,
        StudentStatus $newStatus,
        ?string $reason = null,
        ?string $effectiveDate = null,
        ?string $changedBy = null
    ): Student {
        // Validate transition
        if (!$this->isValidTransition($student->status, $newStatus)) {
            throw new InvalidArgumentException(
                "Invalid status transition from {$student->status->value} to {$newStatus->value}"
            );
        }

        return DB::transaction(function () use ($student, $newStatus, $reason, $effectiveDate, $changedBy) {
            $oldStatus = $student->status;
            
            // Update student status
            $student->update(['status' => $newStatus->value]);

            // Record in status history
            StudentStatusHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus->value,
                'new_status' => $newStatus->value,
                'reason' => $reason,
                'changed_by' => $changedBy ?? auth()->id(),
                'effective_date' => $effectiveDate ?? now()->toDateString(),
            ]);

            // Audit log
            $this->audit->log('student_status_changed', $student, [
                'old_status' => $oldStatus->value,
            ], [
                'new_status' => $newStatus->value,
                'reason' => $reason,
            ]);

            return $student->fresh();
        });
    }

    /**
     * Check if status transition is valid
     */
    public function isValidTransition(StudentStatus $currentStatus, StudentStatus $newStatus): bool
    {
        // Same status is not a transition
        if ($currentStatus === $newStatus) {
            return false;
        }

        // Check if transition is allowed
        $allowedTransitions = $this->validTransitions[$currentStatus->value] ?? [];
        
        return in_array($newStatus->value, $allowedTransitions);
    }

    /**
     * Get allowed transitions for a status
     */
    public function getAllowedTransitions(StudentStatus $currentStatus): array
    {
        $allowed = $this->validTransitions[$currentStatus->value] ?? [];
        
        return array_map(
            fn($status) => StudentStatus::from($status),
            $allowed
        );
    }

    /**
     * Check if status is terminal
     */
    public function isTerminalStatus(StudentStatus $status): bool
    {
        return empty($this->validTransitions[$status->value]);
    }

    /**
     * Get status statistics
     */
    public function getStatusStatistics(): array
    {
        return [
            'active' => Student::where('status', StudentStatus::Active)->count(),
            'suspended' => Student::where('status', StudentStatus::Suspended)->count(),
            'withdrawn' => Student::where('status', StudentStatus::Withdrawn)->count(),
            'transferred' => Student::where('status', StudentStatus::Transferred)->count(),
            'graduated' => Student::where('status', StudentStatus::Graduated)->count(),
            'total' => Student::count(),
        ];
    }
}
