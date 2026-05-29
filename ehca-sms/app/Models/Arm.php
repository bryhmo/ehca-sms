<?php

namespace App\Models;

use App\Enums\ArmName;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Arm extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'arms';

    protected $fillable = [
        'name',
    ];

    protected function casts(): array
    {
        return [
            'name' => ArmName::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function classArms(): HasMany
    {
        return $this->hasMany(ClassArm::class);
    }
}
