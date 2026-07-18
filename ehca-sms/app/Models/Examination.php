<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'academic_session_id',
        'term_id',
        'start_date',
        'end_date',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ExaminationSchedule::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(ExaminationScore::class);
    }

    // -------------------------------------------------------------------------
    // Helper Methods
    // -------------------------------------------------------------------------

    /**
     * Publish the examination.
     */
    public function publish(): bool
    {
        return $this->update(['is_published' => true]);
    }

    /**
     * Unpublish the examination.
     */
    public function unpublish(): bool
    {
        return $this->update(['is_published' => false]);
    }
}
