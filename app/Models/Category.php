<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'is_active',
        'order',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the menus for the category.
     */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * Get the active menus for the category.
     */
    public function activeMenus()
    {
        return $this->hasMany(Menu::class)->where('is_available', true);
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order by display order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Scope a query to search categories.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%");
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the menu count for the category.
     */
    public function getMenuCountAttribute()
    {
        return $this->menus()->where('is_available', true)->count();
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Tidak Aktif';
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Check if category has menus.
     */
    public function hasMenus()
    {
        return $this->menus()->count() > 0;
    }

    /**
     * Get the formatted name with emoji.
     */
    public function getDisplayNameAttribute()
    {
        return ($this->icon ? $this->icon . ' ' : '') . $this->name;
    }
}