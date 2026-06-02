<?php

namespace App\Services;

use App\Enums\StudentStatus;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\StudentClassAssignment;
use App\Models\StudentTransferHistory;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StudentTransferService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Transfer student to new class arm and/or session
     */
    public function transferStudent(
        Student $student,
        ClassArm $newClassArm,
        string $newSessionId,
        ?string $reason = null,
        ?string $transferDate = null,
        ?int $transferredBy = null
    ): StudentTransferHistory {
        // Validate student can be transferred
        $this->validateTransfer($student);

        return DB::transaction(function () use (
            $student,
            $newClassArm,
            $newSessionId,
            $reason,
            $transferDate,
            $transferredBy
        ) {
            // Get current assignment
            $currentAssignment = $student->currentClassAssignment;

            // Create transfer history record
            $transfer = StudentTransferHistory::create([
                'student_id' => $student->id,
                'old_class_arm_id' => $currentAssignment?->class_arm_id,
                'new_class_arm_id' => $newClassArm->id,
                'old_session_id' => $currentAssignment?->academic_session_id,
                'new_session_id' => $newSessionId,
                'transfer_reason' => $reason,
                'transferred_by' => $transferredBy ?? auth()->id(),
                'transfer_date' => $transferDate ?? now()->toDateString(),
            ]);

            // Mark current assignment as not current
            if ($currentAssignment) {
                $currentAssignment->update(['is_current' => false]);
            }

            // Create new class assignment
            StudentClassAssignment::create([
                'student_id' => $student->id,
                'academic_session_id' => $newSessionId,
                'term_id' => $currentAssignment?->term_id,
                'class_arm_id' => $newClassArm->id,
                'is_current' => true,
            ]);

            // Audit log
            $this->audit->log('student_transferred', $student, [
                'old_class_arm_id' => $currentAssignment?->class_arm_id,
                'old_session_id' => $currentAssignment?->academic_session_id,
            ], [
                'new_class_arm_id' => $newClassArm->id,
                'new_session_id' => $newSessionId,
                'reason' => $reason,
            ]);

            return $transfer;
        });
    }

    /**
     * Validate student can be transferred
     */
    protected function validateTransfer(Student $student): void
    {
        if ($student->status === StudentStatus::Withdrawn) {
            throw new InvalidArgumentException('Cannot transfer withdrawn students');
        }

        if ($student->status === StudentStatus::Graduated) {
            throw new InvalidArgumentException('Cannot transfer graduated students');
        }

        if ($student->status === StudentStatus::Transferred) {
            throw new InvalidArgumentException('Cannot transfer students who are already transferred');
        }
    }

    /**
     * Get transfer statistics for dashboard
     */
    public function getTransferStatistics(?int $sessionId = null): array
    {
        $query = StudentTransferHistory::query();

        if ($sessionId) {
            $query->where('new_session_id', $sessionId);
        }

        return [
            'total_transfers' => $query->count(),
            'transfers_this_month' => $query->whereMonth('transfer_date', now()->month)
                ->whereYear('transfer_date', now()->year)
                ->count(),
        ];
    }
}
