<?php

namespace App\Models;

use App\Enums\QualificationType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffQualification extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'staff_profile_id',
        'qualification_type',
        'qualification_name',
        'institution',
        'course_of_study',
        'year_obtained',
        'grade',
        'certificate_number',
        'certificate_file',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'year_obtained' => 'integer',
            'qualification_type' => QualificationType::class,
        ];
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
