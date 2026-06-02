<?php

namespace App\Models;

use App\Enums\PromotionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionHistory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'promotion_history';

    protected $fillable = [
        'student_id',
        'from_class_arm_id',
        'to_class_arm_id',
        'academic_session_id',
        'promotion_status',
        'promoted_by',
        'promotion_date',
        'remarks',
    ];

    protected $casts = [
        'promotion_status' => PromotionStatus::class,
        'promotion_date' => 'date',
    ];

    /**
     * Get the student who was promoted
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the from class arm
     */
    public function fromClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'from_class_arm_id');
    }

    /**
     * Get the to class arm
     */
    public function toClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'to_class_arm_id');
    }

    /**
     * Get the academic session
     */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /**
     * Get the user who performed the promotion
     */
    public function promotedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'promoted_by');
    }
}
