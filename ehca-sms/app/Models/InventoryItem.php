<?php

namespace App\Models;

use App\Enums\InventoryCategory;
use App\Enums\InventoryCondition;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'inventory_items';

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'condition',
        'acquisition_date',
        'location',
        'decommissioned_at',
    ];

    protected function casts(): array
    {
        return [
            'category'          => InventoryCategory::class,
            'condition'         => InventoryCondition::class,
            'acquisition_date'  => 'date',
            'decommissioned_at' => 'date',
        ];
    }
}
