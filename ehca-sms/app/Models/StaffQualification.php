<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffQualification extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'staff_profile_id',
        'qualification_name',
        'institution',
        'year_obtained',
        'grade',
        'certificate_file',
    ];

    protected function casts(): array
    {
        return [
            'year_obtained' => 'integer',
        ];
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
