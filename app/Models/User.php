<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'email',
        'password',
        'phone',
        'full_name',
        'role',
        'profile_image',
        'is_active',
        'last_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'initials',
        'role_label',
        'status_label',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the customer profile associated with the user.
     */
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    /**
     * Get the employee profile associated with the user.
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Get the admin profile associated with the user.
     */
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    /**
     * Get the orders for the customer.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * Get the deliveries assigned to this employee.
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'driver_id');
    }

    /**
     * Get the notifications for the user.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the reviews written by the user.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    /**
     * Get the reservations made by the user.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'customer_id');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the user's initials.
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->full_name);
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }
        return $initials ?: 'U';
    }

    /**
     * Get the role label.
     */
    public function getRoleLabelAttribute(): string
    {
        return [
            'admin' => 'Administrator',
            'employee' => 'Karyawan',
            'customer' => 'Pelanggan',
        ][$this->role] ?? 'Unknown';
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'Aktif' : 'Tidak Aktif';
    }

    /**
     * Get the profile photo URL.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }

        // Generate avatar from initials
        $bgColors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD'];
        $color = $bgColors[abs(crc32($this->email)) % count($bgColors)];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($this->full_name) . "&background=" . ltrim($color, '#') . "&color=fff&size=128";
    }

    /**
     * Get the full name with role badge.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name . ' (' . $this->role_label . ')';
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive users.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include users with a specific role.
     */
    public function scopeByRole($query, $role)
    {
        if (is_array($role)) {
            return $query->whereIn('role', $role);
        }
        return $query->where('role', $role);
    }

    /**
     * Scope a query to only include admins.
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope a query to only include employees.
     */
    public function scopeEmployees($query)
    {
        return $query->where('role', 'employee');
    }

    /**
     * Scope a query to only include customers.
     */
    public function scopeCustomers($query)
    {
        return $query->where('role', 'customer');
    }

    /**
     * Scope a query to only include verified users.
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    /**
     * Scope a query to search users.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone', 'LIKE', "%{$search}%");
        });
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Check if user has a specific role.
     */
    public function hasRole($roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is employee.
     */
    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    /**
     * Check if user is customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Mark user as active.
     */
    public function markAsActive(): void
    {
        $this->is_active = true;
        $this->save();
    }

    /**
     * Mark user as inactive.
     */
    public function markAsInactive(): void
    {
        $this->is_active = false;
        $this->save();
    }

    /**
     * Update last login timestamp.
     */
    public function updateLastLogin(): void
    {
        $this->last_login = now();
        $this->save();
    }

    /**
     * Generate a new API token for the user.
     */
    public function generateApiToken(): string
    {
        return $this->createToken('auth_token')->plainTextToken;
    }

    /**
     * Check if email is verified.
     */
    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Send email verification notification.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new \Illuminate\Auth\Notifications\VerifyEmail);
    }

    /**
     * Get user's total orders count.
     */
    public function getTotalOrdersCount(): int
    {
        return $this->orders()->count();
    }

    /**
     * Get user's total spending.
     */
    public function getTotalSpending(): float
    {
        return $this->orders()
            ->where('status', 'completed')
            ->sum('total');
    }

    /**
     * Get user's loyalty points (if customer).
     */
    public function getLoyaltyPoints(): int
    {
        if ($this->isCustomer() && $this->customer) {
            return $this->customer->loyalty_points;
        }
        return 0;
    }

    // ============================================================
    // MUTATORS
    // ============================================================

    /**
     * Hash the password when setting it.
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Format phone number.
     */
    public function setPhoneAttribute($value)
    {
        // Remove all non-numeric characters
        $this->attributes['phone'] = preg_replace('/[^0-9]/', '', $value);
    }

    /**
     * Capitalize full name.
     */
    public function setFullNameAttribute($value)
    {
        $this->attributes['full_name'] = ucwords(strtolower($value));
    }

    // ============================================================
    // STATIC METHODS
    // ============================================================

    /**
     * Create a new user with customer profile.
     */
    public static function createWithCustomer(array $data): User
    {
        return \DB::transaction(function () use ($data) {
            $user = self::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'customer',
            ]);

            $user->customer()->create();

            return $user;
        });
    }

    /**
     * Create a new user with employee profile.
     */
    public static function createWithEmployee(array $data): User
    {
        return \DB::transaction(function () use ($data) {
            $user = self::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'employee',
            ]);

            $user->employee()->create([
                'employee_code' => $data['employee_code'] ?? 'EMP-' . Str::random(6),
                'position' => $data['position'] ?? null,
                'hire_date' => $data['hire_date'] ?? now(),
            ]);

            return $user;
        });
    }

    /**
     * Create a new user with admin profile.
     */
    public static function createWithAdmin(array $data): User
    {
        return \DB::transaction(function () use ($data) {
            $user = self::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'admin',
            ]);

            $user->admin()->create([
                'admin_level' => $data['admin_level'] ?? 'content_manager',
            ]);

            return $user;
        });
    }
}