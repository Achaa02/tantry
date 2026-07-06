<?php
// app/Models/Admin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_level',
        'dashboard_preferences',
    ];

    protected $casts = [
        'dashboard_preferences' => 'array',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    public function getAdminLevelLabelAttribute(): string
    {
        return [
            'super_admin' => 'Super Admin',
            'manager' => 'Manager',
            'content_manager' => 'Content Manager',
            'report_viewer' => 'Report Viewer',
        ][$this->admin_level] ?? $this->admin_level;
    }

    public function getFullNameAttribute(): string
    {
        return $this->user->full_name;
    }

    // ============================================================
    // SCOPES
    // ============================================================

    public function scopeSuperAdmin($query)
    {
        return $query->where('admin_level', 'super_admin');
    }

    public function scopeManagers($query)
    {
        return $query->where('admin_level', 'manager');
    }

    // ============================================================
    // METHODS
    // ============================================================

    public function hasPermission(string $permission): bool
    {
        $permissions = [
            'super_admin' => ['all'],
            'manager' => ['all', 'manage_users', 'manage_orders', 'manage_reports'],
            'content_manager' => ['manage_content', 'manage_menu'],
            'report_viewer' => ['view_reports'],
        ];

        $allowed = $permissions[$this->admin_level] ?? [];
        
        return in_array('all', $allowed) || in_array($permission, $allowed);
    }
}