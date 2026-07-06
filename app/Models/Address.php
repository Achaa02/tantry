<?php
// app/Models/Address.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'label',
        'recipient_name',
        'recipient_phone',
        'full_address',
        'city',
        'district',
        'sub_district',
        'postal_code',
        'latitude',
        'longitude',
        'landmark',
        'is_default',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_default' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'full_address_display',
        'coordinates',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the customer that owns the address.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the orders for the address.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get full address display.
     */
    public function getFullAddressDisplayAttribute()
    {
        $parts = array_filter([
            $this->full_address,
            $this->sub_district,
            $this->district,
            $this->city,
        ]);
        return implode(', ', $parts);
    }

    /**
     * Get coordinates as array.
     */
    public function getCoordinatesAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return [
                'lat' => $this->latitude,
                'lng' => $this->longitude,
            ];
        }
        return null;
    }

    /**
     * Get the label with default indicator.
     */
    public function getLabelWithDefaultAttribute()
    {
        return $this->label . ($this->is_default ? ' (Default)' : '');
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include default addresses.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope a query to filter by city.
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Scope a query to filter by district.
     */
    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }

    /**
     * Scope a query to search addresses.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_address', 'LIKE', "%{$search}%")
              ->orWhere('recipient_name', 'LIKE', "%{$search}%")
              ->orWhere('recipient_phone', 'LIKE', "%{$search}%");
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Set address as default.
     */
    public function setAsDefault()
    {
        // Remove default from other addresses
        $this->customer->addresses()
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        $this->is_default = true;
        $this->save();

        // Update customer default address
        $this->customer->default_address = $this->full_address;
        $this->customer->save();
    }

    /**
     * Check if address has coordinates.
     */
    public function hasCoordinates()
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    /**
     * Get distance from coordinates.
     */
    public function getDistanceFrom($lat, $lng)
    {
        if (!$this->hasCoordinates()) {
            return null;
        }

        $earthRadius = 6371;
        $dLat = deg2rad($lat - $this->latitude);
        $dLng = deg2rad($lng - $this->longitude);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($lat)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c;
    }
}