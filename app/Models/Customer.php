<?php
// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'loyalty_points',
        'total_orders',
        'total_spent',
        'default_address',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'loyalty_points' => 'integer',
        'total_orders' => 'integer',
        'total_spent' => 'decimal:2',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'loyalty_level',
        'points_to_next_level',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the user that owns the customer profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the addresses for the customer.
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get the default address.
     */
    public function defaultAddress()
    {
        return $this->belongsTo(Address::class, 'default_address_id');
    }

    /**
     * Get the orders for the customer.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the reservations for the customer.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get the reviews for the customer.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the promotions usage for the customer.
     */
    public function promotionsUsage()
    {
        return $this->hasMany(PromotionUsage::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the loyalty level based on points.
     */
    public function getLoyaltyLevelAttribute(): string
    {
        $points = $this->loyalty_points;
        
        if ($points >= 1000) return 'Platinum';
        if ($points >= 500) return 'Gold';
        if ($points >= 200) return 'Silver';
        if ($points >= 50) return 'Bronze';
        return 'Regular';
    }

    /**
     * Get points needed to reach next level.
     */
    public function getPointsToNextLevelAttribute(): int
    {
        $points = $this->loyalty_points;
        
        if ($points < 50) return 50 - $points;
        if ($points < 200) return 200 - $points;
        if ($points < 500) return 500 - $points;
        if ($points < 1000) return 1000 - $points;
        return 0;
    }

    /**
     * Get the loyalty discount percentage.
     */
    public function getLoyaltyDiscountAttribute(): float
    {
        return match($this->loyalty_level) {
            'Platinum' => 10,
            'Gold' => 7,
            'Silver' => 5,
            'Bronze' => 3,
            default => 0,
        };
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include customers with high loyalty points.
     */
    public function scopeHighLoyalty($query, $points = 100)
    {
        return $query->where('loyalty_points', '>=', $points);
    }

    /**
     * Scope a query to search customers.
     */
    public function scopeSearch($query, $search)
    {
        return $query->whereHas('user', function ($q) use ($search) {
            $q->where('full_name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone', 'LIKE', "%{$search}%");
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Add loyalty points to customer.
     */
    public function addLoyaltyPoints(int $points): void
    {
        $this->increment('loyalty_points', $points);
    }

    /**
     * Use loyalty points.
     */
    public function useLoyaltyPoints(int $points): bool
    {
        if ($this->loyalty_points < $points) {
            return false;
        }

        $this->decrement('loyalty_points', $points);
        return true;
    }

    /**
     * Update order statistics.
     */
    public function updateOrderStats(float $orderTotal): void
    {
        $this->increment('total_orders');
        $this->increment('total_spent', $orderTotal);
    }

    /**
     * Get the full name of the customer.
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->full_name;
    }

    /**
     * Get the email of the customer.
     */
    public function getEmailAttribute(): string
    {
        return $this->user->email;
    }

    /**
     * Get the phone of the customer.
     */
    public function getPhoneAttribute(): string
    {
        return $this->user->phone;
    }

    /**
     * Check if customer can redeem points.
     */
    public function canRedeemPoints(int $points): bool
    {
        return $this->loyalty_points >= $points;
    }

    /**
     * Get the value of loyalty points in Rupiah.
     */
    public function getPointsValueAttribute(): float
    {
        return $this->loyalty_points * 100; // 1 point = Rp 100
    }
}