<?php
// app/Models/CartItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cart_id',
        'menu_id',
        'quantity',
        'price',
        'notes',
        'customizations',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'customizations' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'subtotal',
        'menu_name',
        'menu_image',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the cart that owns the item.
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the menu for the item.
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the subtotal.
     */
    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    /**
     * Get menu name.
     */
    public function getMenuNameAttribute()
    {
        return $this->menu->name;
    }

    /**
     * Get menu image.
     */
    public function getMenuImageAttribute()
    {
        return $this->menu->image_url;
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Update quantity.
     */
    public function updateQuantity($quantity)
    {
        $this->quantity = $quantity;
        $this->save();
        return $this;
    }

    /**
     * Check if item has customizations.
     */
    public function hasCustomizations()
    {
        return !empty($this->customizations);
    }
}