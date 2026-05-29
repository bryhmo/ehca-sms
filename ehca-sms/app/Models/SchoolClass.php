<?php

namespace App\Models;

use App\Enums\ClassName;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'school_classes';

    protected $fillable = [
        'name',
    ];

    protected function casts(): array
    {
        return [
            'name' => ClassName::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function classArms(): HasMany
    {
        return $this->hasMany(ClassArm::class, 'school_class_id');
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class, 'school_class_id');
    }
}
