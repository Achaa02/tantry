<?php
// app/Models/Content.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Content extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'type',
        'status',
        'published_at',
        'meta',
        'views',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'meta' => 'array',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'status_label',
        'type_label',
        'formatted_published_at',
        'featured_image_url',
        'excerpt_short',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the user who created the content.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who updated the content.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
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
            'draft' => 'Draft',
            'pending' => 'Pending Review',
            'published' => 'Published',
            'archived' => 'Archived',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get the type label.
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'page' => 'Halaman',
            'article' => 'Artikel',
            'banner' => 'Banner',
            'promo' => 'Promo',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get formatted published at.
     */
    public function getFormattedPublishedAtAttribute()
    {
        if ($this->published_at) {
            return $this->published_at->format('d M Y H:i');
        }
        return null;
    }

    /**
     * Get featured image URL.
     */
    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return null;
    }

    /**
     * Get short excerpt.
     */
    public function getExcerptShortAttribute()
    {
        if ($this->excerpt) {
            return Str::limit($this->excerpt, 100);
        }
        return Str::limit(strip_tags($this->content), 100);
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include published content.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope a query to only include draft content.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to search content.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%")
              ->orWhere('excerpt', 'LIKE', "%{$search}%");
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Publish the content.
     */
    public function publish()
    {
        $this->status = 'published';
        $this->published_at = now();
        $this->save();
    }

    /**
     * Archive the content.
     */
    public function archive()
    {
        $this->status = 'archived';
        $this->save();
    }

    /**
     * Increment view count.
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Check if content is published.
     */
    public function isPublished()
    {
        return $this->status === 'published' && $this->published_at <= now();
    }

    /**
     * Generate slug.
     */
    public static function generateSlug($title)
    {
        return Str::slug($title) . '-' . uniqid();
    }
}