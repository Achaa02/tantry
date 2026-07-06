<?php
// app/Models/Notification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'type_label',
        'status_label',
        'time_ago',
        'is_unread',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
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
            'order' => 'Pesanan',
            'payment' => 'Pembayaran',
            'delivery' => 'Pengiriman',
            'promotion' => 'Promosi',
            'system' => 'Sistem',
            'reservation' => 'Reservasi',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        return $this->is_read ? 'Dibaca' : 'Belum Dibaca';
    }

    /**
     * Get time ago.
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Check if notification is unread.
     */
    public function getIsUnreadAttribute()
    {
        return !$this->is_read;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Mark notification as read.
     */
    public function markAsRead()
    {
        $this->is_read = true;
        $this->read_at = now();
        $this->save();
    }

    /**
     * Mark notification as unread.
     */
    public function markAsUnread()
    {
        $this->is_read = false;
        $this->read_at = null;
        $this->save();
    }

    /**
     * Create notification for multiple users.
     */
    public static function sendToMany($userIds, $data)
    {
        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'type' => $data['type'],
                'title' => $data['title'],
                'message' => $data['message'],
                'link' => $data['link'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        return self::insert($notifications);
    }
}