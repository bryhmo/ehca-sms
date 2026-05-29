<?php

namespace App\Models;

use App\Enums\PromotionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCard extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'report_cards';

    protected $fillable = [
        'student_id',
        'academic_session_id',
        'term_id',
        'class_teacher_comment',
        'principal_comment',
        'promotion_status',
        'is_approved',
        'approved_by',
        'approved_at',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'promotion_status' => PromotionStatus::class,
            'is_approved'      => 'boolean',
            'approved_at'      => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
