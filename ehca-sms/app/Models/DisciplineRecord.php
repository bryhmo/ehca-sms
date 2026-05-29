<?php

namespace App\Models;

use App\Enums\DisciplineType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplineRecord extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'discipline_records';

    protected $fillable = [
        'student_id',
        'type',
        'description',
        'incident_date',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'type'          => DisciplineType::class,
            'incident_date' => 'date',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
