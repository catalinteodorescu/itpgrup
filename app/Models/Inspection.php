<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id', 'customer_id', 'location_id', 'inspector_id', 'insurer_id',
        'inspected_at', 'valid_until', 'odometer_km', 'cost', 'is_paid', 'is_active',
        'sitp_code', 'approval_number', 'engine_code', 'engine_serial', 'color',
        'delegate_name', 'delegate_address', 'delegate_id_series', 'delegate_id_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'date',
            'valid_until' => 'date',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
            'cost' => 'decimal:2',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(Inspector::class);
    }

    public function insurer(): BelongsTo
    {
        return $this->belongsTo(Insurer::class);
    }

    public function isExpired(): bool
    {
        return $this->valid_until !== null && $this->valid_until->isPast();
    }
}
