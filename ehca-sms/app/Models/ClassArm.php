<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassArm extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'class_arms';

    protected $fillable = [
        'school_class_id',
        'arm_id',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function arm(): BelongsTo
    {
        return $this->belongsTo(Arm::class);
    }

    public function classArmSubjects(): HasMany
    {
        return $this->hasMany(ClassArmSubject::class);
    }

    public function classArmTeachers(): HasMany
    {
        return $this->hasMany(ClassArmTeacher::class);
    }

    public function studentClassAssignments(): HasMany
    {
        return $this->hasMany(StudentClassAssignment::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function promotionRecordsFrom(): HasMany
    {
        return $this->hasMany(PromotionRecord::class, 'from_class_arm_id');
    }

    public function promotionRecordsTo(): HasMany
    {
        return $this->hasMany(PromotionRecord::class, 'to_class_arm_id');
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Returns the display name, e.g. "JSS1A".
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->schoolClass->name->value . $this->arm->name->value;
    }
}
