<?php

namespace App\Models;

use App\Enums\EmploymentType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploymentHistory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'staff_profile_id',
        'position',
        'employment_type',
        'employment_grade',
        'salary_grade',
        'department_id',
        'start_date',
        'end_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'employment_type' => EmploymentType::class,
        ];
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Check if this is the current/active employment record
     */
    public function isActive(): bool
    {
        return $this->end_date === null || $this->end_date->isFuture();
    }

    /**
     * Get employment duration in human readable format
     */
    public function getDurationAttribute(): string
    {
        $endDate = $this->end_date ?? now();
        $diff = $this->start_date->diff($endDate);
        
        $years = $diff->y;
        $months = $diff->m;
        
        if ($years > 0 && $months > 0) {
            return "{$years} year(s) {$months} month(s)";
        } elseif ($years > 0) {
            return "{$years} year(s)";
        } elseif ($months > 0) {
            return "{$months} month(s)";
        } else {
            return "Less than a month";
        }
    }
}
