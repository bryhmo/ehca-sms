<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportRoute extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'transport_routes';

    protected $fillable = [
        'route_name',
        'description',
        'vehicle_registration',
        'vehicle_type',
        'driver_name',
        'driver_phone',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function allocations(): HasMany
    {
        return $this->hasMany(TransportAllocation::class);
    }
}
