<?php

namespace App\Models;

use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\StaffType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffProfile extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'staff_profiles';

    protected $fillable = [
        'user_id',
        'staff_id_number',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone_number',
        'address',
        'state_of_origin',
        'nationality',
        'passport_photo',
        'employment_date',
        'designation',
        'department_id',
        'employment_status',
        'staff_type',
        'highest_qualification',
        'salary_info',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'salary_info',
    ];

    protected function casts(): array
    {
        return [
            'employment_date' => 'date',
            'date_of_birth' => 'date',
            'gender' => Gender::class,
            'employment_status' => EmploymentStatus::class,
            'staff_type' => StaffType::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(StaffQualification::class);
    }

    public function employmentHistory(): HasMany
    {
        return $this->hasMany(EmploymentHistory::class)->orderByDesc('start_date');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(StaffStatusHistory::class)->orderByDesc('effective_date');
    }

    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(ClassArmSubject::class, 'teacher_user_id', 'user_id');
    }
}
