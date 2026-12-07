<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'part_number',
        'name',
        'unit',
        'description',
    ];

    public function stocks(): HasMany
    {
        return $this->hasMany(ItemStock::class);
    }

    public function vehicleTypes(): BelongsToMany
    {
        return $this->belongsToMany(
            VehicleType::class,
            'item_vehicle_type'
        );
    }
}
