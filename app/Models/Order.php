<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_number',
        'type',
        'table_id',
        'address_id',
        'order_date',
        'status',
        'subtotal',
        'tax',
        'delivery_fee',
        'discount',
        'total',
        'payment_status',
        'payment_method',
        'notes',
        'promo_code',
        'points_used',
        'points_earned',
        'customizations',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'points_used' => 'integer',
        'points_earned' => 'integer',
        'customizations' => 'array',
    ];

    protected $appends = [
        'status_label',
        'payment_status_label',
        'type_label',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'preparing' => 'Dimasak',
            'ready' => 'Siap',
            'delivering' => 'Diantar',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getPaymentStatusLabelAttribute()
    {
        $labels = [
            'unpaid' => 'Belum Bayar',
            'paid' => 'Lunas',
            'refunded' => 'Dikembalikan',
        ];
        return $labels[$this->payment_status] ?? $this->payment_status;
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'dine_in' => 'Makan di Tempat',
            'takeaway' => 'Bawa Pulang',
            'delivery' => 'Antar',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByDate($query, $start, $end)
    {
        return $query->whereBetween('order_date', [$start, $end]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // ============================================================
    // METHODS
    // ============================================================

    public function updateStatus($newStatus, $userId = null, $notes = null)
    {
        $this->status = $newStatus;
        $this->save();

        // Log status change
        OrderStatusLog::create([
            'order_id' => $this->id,
            'old_status' => $this->getOriginal('status'),
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'notes' => $notes,
        ]);
    }

    public function calculateTotal()
    {
        $this->subtotal = $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $this->total = $this->subtotal 
            + $this->tax 
            + $this->delivery_fee 
            - $this->discount;

        $this->save();
        return $this->total;
    }
}