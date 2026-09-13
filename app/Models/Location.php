<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'phone', 'address', 'latitude', 'longitude',
        'working_hours', 'color', 'appointments_per_hour', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'working_hours' => 'array',
            'is_active' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function inspectors(): HasMany
    {
        return $this->hasMany(Inspector::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function vehicleTypePrices(): HasMany
    {
        return $this->hasMany(LocationVehicleTypePrice::class);
    }

    public function vehicleTypes(): BelongsToMany
    {
        return $this->belongsToMany(VehicleType::class, 'location_vehicle_type_prices')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Poza stației, dacă există un fișier public/images/stations/{slug}.jpg - altfel null.
     * Folosită pentru hero-uri și carduri; view-urile trebuie să aibă un fallback pentru null.
     */
    public function photoUrl(): ?string
    {
        $path = "images/stations/{$this->slug}.jpg";

        return file_exists(public_path($path)) ? asset($path) : null;
    }

    /**
     * Returnează [ora_start, ora_sfarsit] pentru ziua dată, sau null dacă e închis.
     */
    public function hoursForDate(\Carbon\Carbon $date): ?array
    {
        $hours = $this->working_hours ?? [];
        $key = $date->isSunday() ? 'sun' : ($date->isSaturday() ? 'sat' : 'mon_fri');
        $value = $hours[$key] ?? null;

        if (! $value || str_contains(mb_strtolower($value), 'nchis')) {
            return null;
        }

        $parts = preg_split('/[–-]/u', $value);

        if (count($parts) !== 2) {
            return null;
        }

        return [trim($parts[0]), trim($parts[1])];
    }
}
