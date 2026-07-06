<?php
// app/Models/Cart.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'type',
        'address_id',
        'delivery_fee',
        'discount',
        'promo_code',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'subtotal',
        'tax',
        'total',
        'item_count',
        'type_label',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the customer that owns the cart.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the items in the cart.
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the address for delivery.
     */
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the subtotal.
     */
    public function getSubtotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    /**
     * Get the tax (11%).
     */
    public function getTaxAttribute()
    {
        return $this->subtotal * 0.11;
    }

    /**
     * Get the total.
     */
    public function getTotalAttribute()
    {
        $subtotal = $this->subtotal;
        $tax = $this->tax;
        $deliveryFee = $this->delivery_fee ?? 0;
        $discount = $this->discount ?? 0;
        
        return $subtotal + $tax + $deliveryFee - $discount;
    }

    /**
     * Get item count.
     */
    public function getItemCountAttribute()
    {
        return $this->items->sum('quantity');
    }

    /**
     * Get type label.
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'dine_in' => 'Makan di Tempat',
            'takeaway' => 'Bawa Pulang',
            'delivery' => 'Antar',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Check if cart is empty.
     */
    public function getIsEmptyAttribute()
    {
        return $this->items->count() === 0;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by customer.
     */
    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Add item to cart.
     */
    public function addItem($menuId, $quantity = 1, $price = null, $notes = null, $customizations = null)
    {
        $menu = Menu::findOrFail($menuId);
        $price = $price ?? ($menu->discount_price ?? $menu->price);

        $item = $this->items()->where('menu_id', $menuId)->first();

        if ($item) {
            $item->quantity += $quantity;
            $item->save();
        } else {
            $item = $this->items()->create([
                'menu_id' => $menuId,
                'quantity' => $quantity,
                'price' => $price,
                'notes' => $notes,
                'customizations' => $customizations,
            ]);
        }

        return $item;
    }

    /**
     * Remove item from cart.
     */
    public function removeItem($menuId)
    {
        return $this->items()->where('menu_id', $menuId)->delete();
    }

    /**
     * Update item quantity.
     */
    public function updateQuantity($menuId, $quantity)
    {
        $item = $this->items()->where('menu_id', $menuId)->first();
        if ($item) {
            if ($quantity <= 0) {
                $item->delete();
                return null;
            }
            $item->quantity = $quantity;
            $item->save();
            return $item;
        }
        return null;
    }

    /**
     * Clear all items from cart.
     */
    public function clear()
    {
        return $this->items()->delete();
    }

    /**
     * Apply promo code.
     */
    public function applyPromo($code, $discount)
    {
        $this->promo_code = $code;
        $this->discount = $discount;
        $this->save();
    }

    /**
     * Remove promo code.
     */
    public function removePromo()
    {
        $this->promo_code = null;
        $this->discount = 0;
        $this->save();
    }

    /**
     * Set delivery type.
     */
    public function setType($type)
    {
        $this->type = $type;
        if ($type !== 'delivery') {
            $this->address_id = null;
            $this->delivery_fee = 0;
        }
        $this->save();
    }

    /**
     * Set delivery address.
     */
    public function setAddress($addressId)
    {
        $this->address_id = $addressId;
        $this->save();

        // Calculate delivery fee based on distance
        $this->calculateDeliveryFee();
    }

    /**
     * Calculate delivery fee.
     */
    public function calculateDeliveryFee()
    {
        if ($this->type !== 'delivery' || !$this->address_id) {
            $this->delivery_fee = 0;
            $this->save();
            return 0;
        }

        // Default delivery fee
        $fee = 15000;

        // Check if order qualifies for free delivery
        if ($this->subtotal >= 150000) {
            $fee = 0;
        }

        $this->delivery_fee = $fee;
        $this->save();
        return $fee;
    }
}