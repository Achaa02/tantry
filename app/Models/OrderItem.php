<?php
// app/Models/OrderItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'menu_name',
        'variant',
        'customizations',
        'quantity',
        'price',
        'discount',
        'notes',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'customizations' => 'array',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    public function getSubtotalAttribute()
    {
        return ($this->price - $this->discount) * $this->quantity;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu',
            'preparing' => 'Dimasak',
            'ready' => 'Siap',
            'served' => 'Disajikan',
            'cancelled' => 'Dibatalkan',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePreparing($query)
    {
        return $query->where('status', 'preparing');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'ready');
    }

    // ============================================================
    // METHODS
    // ============================================================

    public function updateStatus($newStatus)
    {
        $this->status = $newStatus;
        $this->save();
    }
}