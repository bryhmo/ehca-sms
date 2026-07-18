<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentConfiguration extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'subject_id',
        'academic_session_id',
        'term_id',
        'assignment_weight',
        'class_test_weight',
        'project_weight',
        'mid_term_weight',
        'examination_weight',
        'configured_by',
    ];

    protected function casts(): array
    {
        return [
            'assignment_weight' => 'integer',
            'class_test_weight' => 'integer',
            'project_weight' => 'integer',
            'mid_term_weight' => 'integer',
            'examination_weight' => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function configuredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'configured_by');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function getTotalWeight(): int
    {
        return $this->assignment_weight
            + $this->class_test_weight
            + $this->project_weight
            + $this->mid_term_weight
            + $this->examination_weight;
    }

    public function isValidWeight(): bool
    {
        return $this->getTotalWeight() === 100;
    }
}
