<?php

namespace App\Models;

use App\Enums\EmploymentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffStatusHistory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'staff_profile_id',
        'old_status',
        'new_status',
        'reason',
        'effective_date',
        'changed_by',
    ];

    protected function casts(): array
    {
        return [
            'old_status' => EmploymentStatus::class,
            'new_status' => EmploymentStatus::class,
            'effective_date' => 'date',
        ];
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
