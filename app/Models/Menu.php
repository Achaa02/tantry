<?php
// app/Models/Menu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'prep_time',
        'stock',
        'is_available',
        'is_featured',
        'is_popular',
        'image',
        'images',
        'variant',
        'customizations',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'images' => 'array',
        'customizations' => 'array',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'final_price',
        'is_low_stock',
        'average_rating',
        'review_count',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the category that owns the menu.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the order items for the menu.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the reviews for the menu.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the cart items for the menu.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the reservation details for the menu.
     */
    public function reservationDetails()
    {
        return $this->hasMany(ReservationDetail::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the final price (discount price if available).
     */
    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * Check if stock is low.
     */
    public function getIsLowStockAttribute()
    {
        return $this->stock <= 5;
    }

    /**
     * Get the average rating.
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->where('approved', true)->avg('rating') ?? 0;
    }

    /**
     * Get the review count.
     */
    public function getReviewCountAttribute()
    {
        return $this->reviews()->where('approved', true)->count();
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-menu.jpg');
    }

    /**
     * Get the gallery images URLs.
     */
    public function getGalleryUrlsAttribute()
    {
        if ($this->images) {
            return collect($this->images)->map(function ($image) {
                return asset('storage/' . $image);
            })->toArray();
        }
        return [];
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include available menus.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
                     ->where('stock', '>', 0);
    }

    /**
     * Scope a query to only include featured menus.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include popular menus.
     */
    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to search menus.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter by price range.
     */
    public function scopePriceRange($query, $min, $max)
    {
        return $query->where(function ($q) use ($min, $max) {
            $q->whereBetween('price', [$min, $max])
              ->orWhereBetween('discount_price', [$min, $max]);
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Reduce stock quantity.
     */
    public function reduceStock($quantity)
    {
        $this->stock -= $quantity;
        $this->save();

        if ($this->is_low_stock) {
            // Trigger low stock notification
            // event(new LowStockWarning($this));
        }
    }

    /**
     * Increase stock quantity.
     */
    public function increaseStock($quantity)
    {
        $this->stock += $quantity;
        $this->save();
    }

    /**
     * Check if menu is available for order.
     */
    public function isAvailableForOrder($quantity = 1)
    {
        return $this->is_available && $this->stock >= $quantity;
    }

    /**
     * Get the formatted price.
     */
    public function getFormattedPrice()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get the formatted discount price.
     */
    public function getFormattedDiscountPrice()
    {
        if ($this->discount_price) {
            return 'Rp ' . number_format($this->discount_price, 0, ',', '.');
        }
        return null;
    }
}