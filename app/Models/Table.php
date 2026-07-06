<?php
// app/Models/Table.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'number',
        'capacity',
        'location',
        'is_available',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'capacity' => 'integer',
        'is_available' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'status_label',
        'display_name',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the reservations for the table.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get the orders for the table.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get active reservations for the table.
     */
    public function activeReservations()
    {
        return $this->hasMany(Reservation::class)
            ->whereIn('status', ['pending', 'confirmed', 'seated']);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        return $this->is_available ? 'Tersedia' : 'Digunakan';
    }

    /**
     * Get the display name.
     */
    public function getDisplayNameAttribute()
    {
        return $this->number . ' (' . $this->capacity . ' orang)';
    }

    /**
     * Get the location label.
     */
    public function getLocationLabelAttribute()
    {
        $labels = [
            'indoor' => 'Indoor',
            'outdoor' => 'Outdoor',
            'vip' => 'VIP',
        ];
        return $labels[$this->location] ?? $this->location;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include available tables.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope a query to only include tables with capacity.
     */
    public function scopeCapacity($query, $guests)
    {
        return $query->where('capacity', '>=', $guests);
    }

    /**
     * Scope a query to filter by location.
     */
    public function scopeByLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Mark table as available.
     */
    public function markAsAvailable()
    {
        $this->is_available = true;
        $this->save();
    }

    /**
     * Mark table as unavailable.
     */
    public function markAsUnavailable()
    {
        $this->is_available = false;
        $this->save();
    }

    /**
     * Check if table is available.
     */
    public function isAvailable()
    {
        return $this->is_available;
    }

    /**
     * Check if table can accommodate guests.
     */
    public function canAccommodate($guests)
    {
        return $this->capacity >= $guests;
    }

    /**
     * Get the current reservation for the table.
     */
    public function getCurrentReservation()
    {
        return $this->reservations()
            ->whereIn('status', ['confirmed', 'seated'])
            ->where('date', now()->toDateString())
            ->first();
    }
}