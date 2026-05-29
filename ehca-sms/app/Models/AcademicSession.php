<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicSession extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'academic_sessions';

    protected $fillable = [
        'label',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function terms(): HasMany
    {
        return $this->hasMany(Term::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function classArmSubjects(): HasMany
    {
        return $this->hasMany(ClassArmSubject::class);
    }

    public function studentClassAssignments(): HasMany
    {
        return $this->hasMany(StudentClassAssignment::class);
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function promotionRecords(): HasMany
    {
        return $this->hasMany(PromotionRecord::class);
    }

    public function transportAllocations(): HasMany
    {
        return $this->hasMany(TransportAllocation::class);
    }
}
