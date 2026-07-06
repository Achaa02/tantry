<?php
// app/Models/Delivery.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'driver_id',
        'driver_name',
        'driver_phone',
        'vehicle',
        'status',
        'current_lat',
        'current_lng',
        'last_update',
        'estimated_arrival',
        'actual_arrival',
        'distance',
        'route',
        'rating',
        'review',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'current_lat' => 'decimal:8',
        'current_lng' => 'decimal:8',
        'distance' => 'decimal:2',
        'route' => 'array',
        'estimated_arrival' => 'datetime',
        'actual_arrival' => 'datetime',
        'last_update' => 'datetime',
        'rating' => 'integer',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'status_label',
        'progress_percentage',
        'formatted_distance',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the order that owns the delivery.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the driver (employee) for the delivery.
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'waiting' => 'Menunggu Kurir',
            'assigned' => 'Kurir Ditugaskan',
            'picked' => 'Pesanan Diambil',
            'ontheway' => 'Dalam Perjalanan',
            'arrived' => 'Tiba di Tujuan',
            'delivered' => 'Terkirim',
            'failed' => 'Gagal',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get the progress percentage.
     */
    public function getProgressPercentageAttribute()
    {
        $progress = [
            'waiting' => 10,
            'assigned' => 25,
            'picked' => 40,
            'ontheway' => 60,
            'arrived' => 85,
            'delivered' => 100,
        ];
        return $progress[$this->status] ?? 0;
    }

    /**
     * Get the formatted distance.
     */
    public function getFormattedDistanceAttribute()
    {
        if ($this->distance) {
            return number_format($this->distance, 1) . ' km';
        }
        return null;
    }

    /**
     * Get the driver full name.
     */
    public function getDriverFullNameAttribute()
    {
        return $this->driver_name ?? $this->driver?->full_name;
    }

    /**
     * Get the driver phone.
     */
    public function getDriverPhoneAttribute()
    {
        return $this->driver_phone ?? $this->driver?->phone;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active deliveries.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['assigned', 'picked', 'ontheway']);
    }

    /**
     * Scope a query to only include waiting deliveries.
     */
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    /**
     * Scope a query to only include delivered deliveries.
     */
    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope a query to filter by driver.
     */
    public function scopeByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Update delivery location.
     */
    public function updateLocation($lat, $lng, $additionalData = [])
    {
        $this->current_lat = $lat;
        $this->current_lng = $lng;
        $this->last_update = now();

        // Add to route history
        $route = $this->route ?? [];
        $route[] = array_merge([
            'lat' => $lat,
            'lng' => $lng,
            'time' => now()->toIso8601String(),
        ], $additionalData);
        $this->route = $route;

        $this->save();

        // Broadcast event for real-time tracking
        // broadcast(new DeliveryLocationUpdated($this));
    }

    /**
     * Update delivery status.
     */
    public function updateStatus($newStatus)
    {
        $oldStatus = $this->status;
        $this->status = $newStatus;

        if ($newStatus === 'delivered') {
            $this->actual_arrival = now();
        }

        $this->save();

        // Update order status accordingly
        $orderStatusMap = [
            'assigned' => 'confirmed',
            'picked' => 'preparing',
            'ontheway' => 'delivering',
            'delivered' => 'completed',
        ];

        if (isset($orderStatusMap[$newStatus])) {
            $this->order->updateStatus($orderStatusMap[$newStatus]);
        }

        // Broadcast event
        // broadcast(new DeliveryStatusUpdated($this));
    }

    /**
     * Assign driver to delivery.
     */
    public function assignDriver($driverId, $driverName = null, $driverPhone = null)
    {
        $this->driver_id = $driverId;
        $this->driver_name = $driverName;
        $this->driver_phone = $driverPhone;
        $this->status = 'assigned';
        $this->estimated_arrival = now()->addMinutes(30);
        $this->save();

        // Update order status
        $this->order->updateStatus('confirmed');
    }

    /**
     * Check if delivery is active.
     */
    public function isActive()
    {
        return in_array($this->status, ['assigned', 'picked', 'ontheway']);
    }

    /**
     * Check if delivery is completed.
     */
    public function isCompleted()
    {
        return $this->status === 'delivered';
    }

    /**
     * Rate the delivery.
     */
    public function rate($rating, $review = null)
    {
        $this->rating = $rating;
        $this->review = $review;
        $this->save();
    }
}