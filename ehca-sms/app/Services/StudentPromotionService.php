<?php

namespace App\Services;

use App\Enums\ClassName;
use App\Enums\PromotionStatus;
use App\Enums\StudentStatus;
use App\Models\ClassArm;
use App\Models\PromotionHistory;
use App\Models\Student;
use App\Models\StudentClassAssignment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StudentPromotionService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Promote student to next class
     */
    public function promoteStudent(
        Student $student,
        ClassArm $toClassArm,
        string $sessionId,
        PromotionStatus $promotionStatus = PromotionStatus::Promoted,
        ?string $remarks = null,
        ?string $promotionDate = null,
        ?int $promotedBy = null
    ): PromotionHistory {
        // Validate promotion
        $this->validatePromotion($student, $toClassArm, $promotionStatus);

        return DB::transaction(function () use (
            $student,
            $toClassArm,
            $sessionId,
            $promotionStatus,
            $remarks,
            $promotionDate,
            $promotedBy
        ) {
            // Get current assignment
            $currentAssignment = $student->currentClassAssignment;

            if (!$currentAssignment) {
                throw new InvalidArgumentException('Student has no current class assignment');
            }

            // Create promotion history record
            $promotion = PromotionHistory::create([
                'student_id' => $student->id,
                'from_class_arm_id' => $currentAssignment->class_arm_id,
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $sessionId,
                'promotion_status' => $promotionStatus->value,
                'promoted_by' => $promotedBy ?? auth()->id(),
                'promotion_date' => $promotionDate ?? now()->toDateString(),
                'remarks' => $remarks,
            ]);

            // If graduated, update student status
            if ($promotionStatus === PromotionStatus::Graduated) {
                $student->update(['status' => StudentStatus::Graduated]);
                
                // Mark current assignment as not current
                $currentAssignment->update(['is_current' => false]);
            } else {
                // Mark current assignment as not current
                $currentAssignment->update(['is_current' => false]);

                // Create new class assignment
                StudentClassAssignment::create([
                    'student_id' => $student->id,
                    'academic_session_id' => $sessionId,
                    'term_id' => $currentAssignment->term_id,
                    'class_arm_id' => $toClassArm->id,
                    'is_current' => true,
                ]);
            }

            // Audit log
            $this->audit->log('student_promoted', $student, [
                'from_class_arm_id' => $currentAssignment->class_arm_id,
            ], [
                'to_class_arm_id' => $toClassArm->id,
                'promotion_status' => $promotionStatus->value,
                'remarks' => $remarks,
            ]);

            return $promotion;
        });
    }

    /**
     * Validate promotion
     */
    protected function validatePromotion(
        Student $student,
        ClassArm $toClassArm,
        PromotionStatus $promotionStatus
    ): void {
        // Check student status
        if ($student->status !== StudentStatus::Active && $student->status !== StudentStatus::Suspended) {
            throw new InvalidArgumentException(
                "Cannot promote students with status: {$student->status->value}"
            );
        }

        // Get current assignment
        $currentAssignment = $student->currentClassAssignment;

        if (!$currentAssignment) {
            throw new InvalidArgumentException('Student has no current class assignment');
        }

        $currentClass = $currentAssignment->classArm->schoolClass->name;
        $toClass = $toClassArm->schoolClass->name;

        // For graduation, must be in JSS3 (highest class)
        if ($promotionStatus === PromotionStatus::Graduated) {
            if ($currentClass !== ClassName::JSS3) {
                throw new InvalidArgumentException('Only JSS3 students can graduate');
            }
            return; // No need to check further for graduation
        }

        // For repeated, must be same class
        if ($promotionStatus === PromotionStatus::Repeated) {
            if ($currentClass !== $toClass) {
                throw new InvalidArgumentException('Repeated students must stay in the same class level');
            }
            return;
        }

        // For promoted, cannot promote beyond JSS3
        if ($currentClass === ClassName::JSS3 && $promotionStatus === PromotionStatus::Promoted) {
            throw new InvalidArgumentException('Cannot promote beyond JSS3. Use Graduated status instead');
        }

        // For promoted, must advance to next class
        $classOrder = [
            ClassName::JSS1->value => 1,
            ClassName::JSS2->value => 2,
            ClassName::JSS3->value => 3,
        ];

        $currentOrder = $classOrder[$currentClass->value] ?? 0;
        $toOrder = $classOrder[$toClass->value] ?? 0;

        if ($toOrder <= $currentOrder) {
            throw new InvalidArgumentException('Promotion must advance to a higher class');
        }
    }

    /**
     * Get promotion statistics for dashboard
     */
    public function getPromotionStatistics(?int $sessionId = null): array
    {
        $query = PromotionHistory::query();

        if ($sessionId) {
            $query->where('academic_session_id', $sessionId);
        }

        return [
            'total_promotions' => $query->where('promotion_status', PromotionStatus::Promoted)->count(),
            'total_repeated' => $query->where('promotion_status', PromotionStatus::Repeated)->count(),
            'total_graduated' => $query->where('promotion_status', PromotionStatus::Graduated)->count(),
            'promotions_this_session' => $query->count(),
        ];
    }
}
