<?php
// app/Models/Reservation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'table_id',
        'code',
        'date',
        'time',
        'guests',
        'special_request',
        'status',
        'checked_in',
        'checked_out',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',
        'guests' => 'integer',
        'checked_in' => 'datetime',
        'checked_out' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'status_label',
        'formatted_date',
        'formatted_time',
        'is_active',
        'is_expired',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the customer that owns the reservation.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the table for the reservation.
     */
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Get the order associated with the reservation.
     */
    public function order()
    {
        return $this->hasOne(Order::class);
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
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'seated' => 'Sedang Makan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'no_show' => 'Tidak Datang',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get formatted date.
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d M Y');
    }

    /**
     * Get formatted time.
     */
    public function getFormattedTimeAttribute()
    {
        return $this->time->format('H:i');
    }

    /**
     * Check if reservation is active.
     */
    public function getIsActiveAttribute()
    {
        return in_array($this->status, ['pending', 'confirmed', 'seated']);
    }

    /**
     * Check if reservation is expired.
     */
    public function getIsExpiredAttribute()
    {
        if ($this->status === 'completed' || $this->status === 'cancelled') {
            return false;
        }

        $reservationDateTime = $this->date->setTimeFrom($this->time);
        return $reservationDateTime < now()->addMinutes(-30);
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active reservations.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'seated']);
    }

    /**
     * Scope a query to only include pending reservations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include confirmed reservations.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to filter by date.
     */
    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateBetween($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }

    /**
     * Scope a query to filter by customer.
     */
    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope a query to filter by table.
     */
    public function scopeByTable($query, $tableId)
    {
        return $query->where('table_id', $tableId);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Confirm the reservation.
     */
    public function confirm()
    {
        $this->status = 'confirmed';
        $this->save();

        // Mark table as unavailable
        if ($this->table) {
            $this->table->markAsUnavailable();
        }
    }

    /**
     * Check in the reservation.
     */
    public function checkIn()
    {
        $this->status = 'seated';
        $this->checked_in = now();
        $this->save();

        // Mark table as unavailable
        if ($this->table) {
            $this->table->markAsUnavailable();
        }
    }

    /**
     * Check out the reservation.
     */
    public function checkOut()
    {
        $this->status = 'completed';
        $this->checked_out = now();
        $this->save();

        // Mark table as available
        if ($this->table) {
            $this->table->markAsAvailable();
        }
    }

    /**
     * Cancel the reservation.
     */
    public function cancel($reason = null)
    {
        $this->status = 'cancelled';
        $this->special_request = $reason;
        $this->save();

        // Mark table as available
        if ($this->table) {
            $this->table->markAsAvailable();
        }
    }

    /**
     * Mark as no show.
     */
    public function markAsNoShow()
    {
        $this->status = 'no_show';
        $this->save();

        // Mark table as available
        if ($this->table) {
            $this->table->markAsAvailable();
        }
    }

    /**
     * Generate reservation code.
     */
    public static function generateCode()
    {
        return 'RSV-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    /**
     * Check if reservation can be cancelled.
     */
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}