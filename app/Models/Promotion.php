<?php
// app/Models/Promotion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'min_order',
        'max_discount',
        'applicable_products',
        'usage_limit',
        'used_count',
        'per_user_limit',
        'start_date',
        'end_date',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'value' => 'decimal:2',
        'min_order' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'applicable_products' => 'array',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'per_user_limit' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'type_label',
        'status_label',
        'is_valid',
        'formatted_value',
        'discount_percentage',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the usage records for the promotion.
     */
    public function usages()
    {
        return $this->hasMany(PromotionUsage::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the type label.
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'percentage' => 'Persentase',
            'fixed' => 'Nominal Tetap',
            'free_shipping' => 'Gratis Ongkir',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return 'Tidak Aktif';
        }
        if ($this->end_date < now()) {
            return 'Kadaluarsa';
        }
        if ($this->start_date > now()) {
            return 'Akan Datang';
        }
        return 'Aktif';
    }

    /**
     * Check if promotion is valid.
     */
    public function getIsValidAttribute()
    {
        return $this->is_active 
            && $this->start_date <= now() 
            && $this->end_date >= now()
            && $this->used_count < $this->usage_limit;
    }

    /**
     * Get formatted value.
     */
    public function getFormattedValueAttribute()
    {
        if ($this->type === 'percentage') {
            return $this->value . '%';
        }
        return 'Rp ' . number_format($this->value, 0, ',', '.');
    }

    /**
     * Get discount percentage for display.
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->type === 'percentage') {
            return $this->value;
        }
        return null;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active promotions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->whereRaw('used_count < usage_limit');
    }

    /**
     * Scope a query to only include valid promotions.
     */
    public function scopeValid($query)
    {
        return $query->active();
    }

    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to search promotions.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('code', 'LIKE', "%{$search}%")
              ->orWhere('name', 'LIKE', "%{$search}%");
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Calculate discount amount.
     */
    public function calculateDiscount($subtotal)
    {
        if ($subtotal < $this->min_order) {
            return 0;
        }

        $discount = match($this->type) {
            'percentage' => $subtotal * ($this->value / 100),
            'fixed' => $this->value,
            'free_shipping' => 0,
            default => 0,
        };

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return $discount;
    }

    /**
     * Check if promotion can be applied to order.
     */
    public function canBeApplied($subtotal, $customerId = null)
    {
        if (!$this->is_valid) {
            return false;
        }

        if ($subtotal < $this->min_order) {
            return false;
        }

        if ($customerId) {
            $usageCount = $this->usages()
                ->where('customer_id', $customerId)
                ->count();
            
            if ($usageCount >= $this->per_user_limit) {
                return false;
            }
        }

        return true;
    }

    /**
     * Increment usage count.
     */
    public function incrementUsage()
    {
        $this->increment('used_count');
    }

    /**
     * Get the remaining usage.
     */
    public function getRemainingUsage()
    {
        return $this->usage_limit - $this->used_count;
    }

    /**
     * Get the remaining per user usage.
     */
    public function getRemainingPerUser($customerId)
    {
        $used = $this->usages()
            ->where('customer_id', $customerId)
            ->count();
        return $this->per_user_limit - $used;
    }
}