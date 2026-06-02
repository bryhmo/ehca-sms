<?php

namespace App\Models;

use App\Enums\BloodGroup;
use App\Enums\Gender;
use App\Enums\Genotype;
use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'students';

    protected $fillable = [
        'admission_number',
        'student_id_number',
        'full_name',
        'gender',
        'date_of_birth',
        'nationality',
        'state_of_origin',
        'lga',
        'religion',
        'home_address',
        'passport_photo',
        'blood_group',
        'genotype',
        'allergies',
        'medical_conditions',
        'previous_school',
        'last_class_completed',
        'transfer_certificate',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'gender'        => Gender::class,
            'blood_group'   => BloodGroup::class,
            'genotype'      => Genotype::class,
            'status'        => StudentStatus::class,
            'date_of_birth' => 'date',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function guardian(): HasOne
    {
        return $this->hasOne(StudentGuardian::class);
    }

    public function classAssignments(): HasMany
    {
        return $this->hasMany(StudentClassAssignment::class);
    }

    public function currentClassAssignment(): HasOne
    {
        return $this->hasOne(StudentClassAssignment::class)
            ->where('is_current', true)
            ->latestOfMany();
    }

    public function parentAccounts(): HasMany
    {
        return $this->hasMany(ParentAccount::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(StudentScore::class);
    }

    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function disciplineRecords(): HasMany
    {
        return $this->hasMany(DisciplineRecord::class);
    }

    public function promotionRecords(): HasMany
    {
        return $this->hasMany(PromotionRecord::class);
    }

    public function libraryCard(): HasOne
    {
        return $this->hasOne(LibraryCard::class);
    }

    public function transportAllocation(): HasOne
    {
        return $this->hasOne(TransportAllocation::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(StudentStatusHistory::class)->orderByDesc('effective_date');
    }

    public function transferHistory(): HasMany
    {
        return $this->hasMany(StudentTransferHistory::class)->orderByDesc('transfer_date');
    }

    public function promotionHistory(): HasMany
    {
        return $this->hasMany(PromotionHistory::class)->orderByDesc('promotion_date');
    }
}
