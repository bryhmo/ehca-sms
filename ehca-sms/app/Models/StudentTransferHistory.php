<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentTransferHistory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'student_transfer_history';

    protected $fillable = [
        'student_id',
        'old_class_arm_id',
        'new_class_arm_id',
        'old_session_id',
        'new_session_id',
        'transfer_reason',
        'transferred_by',
        'transfer_date',
    ];

    protected $casts = [
        'transfer_date' => 'date',
    ];

    /**
     * Get the student who was transferred
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the old class arm
     */
    public function oldClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'old_class_arm_id');
    }

    /**
     * Get the new class arm
     */
    public function newClassArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class, 'new_class_arm_id');
    }

    /**
     * Get the old academic session
     */
    public function oldSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'old_session_id');
    }

    /**
     * Get the new academic session
     */
    public function newSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'new_session_id');
    }

    /**
     * Get the user who performed the transfer
     */
    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }
}
