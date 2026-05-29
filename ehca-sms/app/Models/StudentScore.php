<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentScore extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'student_scores';

    protected $fillable = [
        'student_id',
        'class_arm_subject_id',
        'academic_session_id',
        'term_id',
        'assignment',
        'class_test',
        'project',
        'mid_term_test',
        'examination',
        'grade',
        'position',
        'teacher_remarks',
        'submitted_by',
        'submitted_at',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_approved'  => 'boolean',
            'submitted_at' => 'datetime',
            'approved_at'  => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classArmSubject(): BelongsTo
    {
        return $this->belongsTo(ClassArmSubject::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // -------------------------------------------------------------------------
    // Methods
    // -------------------------------------------------------------------------

    /**
     * Calculate the total score from all assessment components.
     */
    public function calculateTotal(): int
    {
        return (int) (
            ($this->assignment ?? 0)
            + ($this->class_test ?? 0)
            + ($this->project ?? 0)
            + ($this->mid_term_test ?? 0)
            + ($this->examination ?? 0)
        );
    }
}
