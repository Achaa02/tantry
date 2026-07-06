<?php
// app/Models/Payment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'payment_code',
        'method',
        'amount',
        'tax_amount',
        'fee_amount',
        'status',
        'transaction_id',
        'gateway',
        'response',
        'paid_at',
        'refund_amount',
        'refund_date',
        'refund_reason',
        'invoice_url',
        'receipt_number',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'fee_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'response' => 'array',
        'paid_at' => 'datetime',
        'refund_date' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'status_label',
        'method_label',
        'formatted_amount',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the order that owns the payment.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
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
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'success' => 'Berhasil',
            'failed' => 'Gagal',
            'refunded' => 'Dikembalikan',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get the method label.
     */
    public function getMethodLabelAttribute()
    {
        $labels = [
            'cash' => 'Tunai',
            'credit_card' => 'Kartu Kredit',
            'debit_card' => 'Kartu Debit',
            'e_wallet' => 'E-Wallet',
            'bank_transfer' => 'Transfer Bank',
        ];
        return $labels[$this->method] ?? $this->method;
    }

    /**
     * Get the formatted amount.
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Get the formatted refund amount.
     */
    public function getFormattedRefundAmountAttribute()
    {
        if ($this->refund_amount) {
            return 'Rp ' . number_format($this->refund_amount, 0, ',', '.');
        }
        return null;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include successful payments.
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope a query to only include pending payments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include failed payments.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include refunded payments.
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    /**
     * Scope a query to filter by gateway.
     */
    public function scopeByGateway($query, $gateway)
    {
        return $query->where('gateway', $gateway);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Mark payment as success.
     */
    public function markAsSuccess()
    {
        $this->status = 'success';
        $this->paid_at = now();
        $this->save();

        // Update order payment status
        $this->order->payment_status = 'paid';
        $this->order->save();
    }

    /**
     * Mark payment as failed.
     */
    public function markAsFailed()
    {
        $this->status = 'failed';
        $this->save();
    }

    /**
     * Mark payment as refunded.
     */
    public function markAsRefunded($amount = null, $reason = null)
    {
        $this->status = 'refunded';
        $this->refund_amount = $amount ?? $this->amount;
        $this->refund_date = now();
        $this->refund_reason = $reason;
        $this->save();

        // Update order payment status
        $this->order->payment_status = 'refunded';
        $this->order->save();
    }

    /**
     * Check if payment is successful.
     */
    public function isSuccessful()
    {
        return $this->status === 'success';
    }

    /**
     * Check if payment is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is refunded.
     */
    public function isRefunded()
    {
        return $this->status === 'refunded';
    }

    /**
     * Generate payment code.
     */
    public static function generatePaymentCode()
    {
        return 'PAY-' . date('Ymd') . '-' . strtoupper(uniqid());
    }
}