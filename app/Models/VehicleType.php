<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleType extends Model
{
    use HasFactory;

    protected $fillable = ['vehicle_category_id', 'name', 'code', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    public function locationPrices(): HasMany
    {
        return $this->hasMany(LocationVehicleTypePrice::class);
    }

    public function priceAt(Location $location): ?float
    {
        return $this->locationPrices()
            ->where('location_id', $location->id)
            ->value('price');
    }
}
