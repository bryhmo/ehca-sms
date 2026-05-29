<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeBand extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'grade_bands';

    protected $fillable = [
        'min_score',
        'max_score',
        'grade',
        'label',
        'remark',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Static Methods
    // -------------------------------------------------------------------------

    /**
     * Return the active grade band that matches the given score, or null if none found.
     */
    public static function forScore(int $score): ?self
    {
        return static::where('is_active', true)
            ->where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->first();
    }
}
