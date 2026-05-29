<?php

namespace App\Models;

use App\Enums\PromotionOutcome;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionRecord extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'promotion_records';

    protected $fillable = [
        'student_id',
        'academic_session_id',
        'from_class_arm_id',
        'to_class_arm_id',
        'outcome',
        'recommended_outcome',
        'override_reason',
        'approved_by',
        'fee_balance_acknowledged',
    ];

    protected function casts(): array
    {
        return [
            'outcome'                  => PromotionOutcome::class,
            'recommended_outcome'      => PromotionOutcome::class,
            'fee_balance_acknowledged' => 'boolean',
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

    public function fromClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'from_class_arm_id');
    }

    public function toClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'to_class_arm_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
