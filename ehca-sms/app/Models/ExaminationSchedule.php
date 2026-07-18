<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExaminationSchedule extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'examination_id',
        'subject_id',
        'class_arm_id',
        'scheduled_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'venue',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function classArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class);
    }
}
