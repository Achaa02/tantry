<?php
// app/Models/Review.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'order_id',
        'menu_id',
        'rating',
        'comment',
        'images',
        'admin_response',
        'approved',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'rating' => 'integer',
        'images' => 'array',
        'approved' => 'boolean',
        'response_date' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'rating_label',
        'formatted_rating',
        'is_verified',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the customer that owns the review.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the order that owns the review.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the menu that owns the review.
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the rating label.
     */
    public function getRatingLabelAttribute()
    {
        $labels = [
            5 => 'Sangat Baik',
            4 => 'Baik',
            3 => 'Cukup',
            2 => 'Kurang',
            1 => 'Sangat Kurang',
        ];
        return $labels[$this->rating] ?? $this->rating;
    }

    /**
     * Get formatted rating with stars.
     */
    public function getFormattedRatingAttribute()
    {
        return str_repeat('⭐', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    /**
     * Check if review is verified purchase.
     */
    public function getIsVerifiedAttribute()
    {
        return $this->order_id !== null;
    }

    /**
     * Get the customer name.
     */
    public function getCustomerNameAttribute()
    {
        return $this->customer->user->full_name;
    }

    /**
     * Get the customer photo.
     */
    public function getCustomerPhotoAttribute()
    {
        return $this->customer->user->profile_photo_url;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include approved reviews.
     */
    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    /**
     * Scope a query to only include pending reviews.
     */
    public function scopePending($query)
    {
        return $query->where('approved', false);
    }

    /**
     * Scope a query to filter by rating.
     */
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Scope a query to filter by menu.
     */
    public function scopeByMenu($query, $menuId)
    {
        return $query->where('menu_id', $menuId);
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
     * Approve the review.
     */
    public function approve()
    {
        $this->approved = true;
        $this->save();
    }

    /**
     * Reject the review.
     */
    public function reject()
    {
        $this->approved = false;
        $this->save();
    }

    /**
     * Add admin response.
     */
    public function respond($response)
    {
        $this->admin_response = $response;
        $this->response_date = now();
        $this->save();
    }

    /**
     * Check if review has admin response.
     */
    public function hasResponse()
    {
        return !empty($this->admin_response);
    }
}