<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function racks(): HasMany
    {
        return $this->hasMany(Rack::class);
    }

    public function itemStocks()
    {
        return $this->hasMany(ItemStock::class);
    }

}

