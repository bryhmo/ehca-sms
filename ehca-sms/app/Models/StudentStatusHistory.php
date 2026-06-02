<?php

namespace App\Models;

use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentStatusHistory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'student_status_history';

    protected $fillable = [
        'student_id',
        'old_status',
        'new_status',
        'reason',
        'changed_by',
        'effective_date',
    ];

    protected function casts(): array
    {
        return [
            'old_status' => StudentStatus::class,
            'new_status' => StudentStatus::class,
            'effective_date' => 'date',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
