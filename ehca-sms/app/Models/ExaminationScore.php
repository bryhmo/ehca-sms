<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExaminationScore extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'subject_id',
        'examination_id',
        'class_arm_id',
        'assignment_score',
        'class_test_score',
        'project_score',
        'midterm_score',
        'examination_score',
        'total_score',
        'grade',
        'remark',
        'status',
        'entered_by',
        'approved_by',
        'approved_at',
        'teacher_comment',
    ];

    protected function casts(): array
    {
        return [
            'assignment_score' => 'decimal:2',
            'class_test_score' => 'decimal:2',
            'project_score' => 'decimal:2',
            'midterm_score' => 'decimal:2',
            'examination_score' => 'decimal:2',
            'total_score' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function classArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class);
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // -------------------------------------------------------------------------
    // Computed Properties
    // -------------------------------------------------------------------------

    /**
     * Check if the score is in draft status.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if the score is submitted.
     */
    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    /**
     * Check if the score is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the score can be edited.
     */
    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'submitted']);
    }

    // -------------------------------------------------------------------------
    // Score Calculation
    // -------------------------------------------------------------------------

    /**
     * Calculate total score from component scores.
     */
    public function calculateTotalScore(): float
    {
        return $this->assignment_score
            + $this->class_test_score
            + $this->project_score
            + $this->midterm_score
            + $this->examination_score;
    }

    /**
     * Calculate and update total score, grade, and remark.
     */
    public function computeResults(): void
    {
        $this->total_score = $this->calculateTotalScore();
        
        // Get grade based on total score
        $gradeBand = GradeBand::forScore((int) round($this->total_score));
        
        if ($gradeBand) {
            $this->grade = $gradeBand->grade;
            $this->remark = $gradeBand->remark;
        } else {
            $this->grade = null;
            $this->remark = null;
        }
        
        $this->save();
    }

    // -------------------------------------------------------------------------
    // Status Transitions
    // -------------------------------------------------------------------------

    /**
     * Submit the score for approval.
     */
    public function submit(): bool
    {
        if ($this->isDraft()) {
            $this->computeResults();
            return $this->update(['status' => 'submitted']);
        }
        
        return false;
    }

    /**
     * Approve the score.
     */
    public function approve(string $approverId): bool
    {
        if ($this->isSubmitted()) {
            return $this->update([
                'status' => 'approved',
                'approved_by' => $approverId,
                'approved_at' => now(),
            ]);
        }
        
        return false;
    }

    /**
     * Return score to draft from submitted status.
     */
    public function returnToDraft(): bool
    {
        if ($this->isSubmitted()) {
            return $this->update(['status' => 'draft']);
        }
        
        return false;
    }
}
