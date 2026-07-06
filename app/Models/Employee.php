<?php
// app/Models/Employee.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'employee_code',
        'position',
        'hire_date',
        'salary',
        'shift_schedule',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'hire_date' => 'date',
        'salary' => 'decimal:2',
        'shift_schedule' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'full_name',
        'email',
        'phone',
        'status_label',
        'tenure',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Get the user that owns the employee profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the deliveries assigned to the employee.
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'driver_id');
    }

    /**
     * Get the orders processed by the employee (for tracking).
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'processed_by');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Get the full name of the employee.
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->full_name;
    }

    /**
     * Get the email of the employee.
     */
    public function getEmailAttribute(): string
    {
        return $this->user->email;
    }

    /**
     * Get the phone of the employee.
     */
    public function getPhoneAttribute(): string
    {
        return $this->user->phone;
    }

    /**
     * Get the status label of the employee.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->user->is_active ? 'Aktif' : 'Tidak Aktif';
    }

    /**
     * Get the tenure of the employee in months.
     */
    public function getTenureAttribute(): string
    {
        if (!$this->hire_date) return 'N/A';
        
        $diff = $this->hire_date->diff(now());
        $months = $diff->y * 12 + $diff->m;
        
        if ($months < 1) return 'Kurang dari 1 bulan';
        if ($months < 12) return $months . ' bulan';
        
        $years = floor($months / 12);
        $remainingMonths = $months % 12;
        
        if ($remainingMonths > 0) {
            return $years . ' tahun ' . $remainingMonths . ' bulan';
        }
        return $years . ' tahun';
    }

    /**
     * Get the employee's shift schedule in readable format.
     */
    public function getShiftScheduleAttribute($value)
    {
        $schedule = json_decode($value, true) ?? [];
        
        if (empty($schedule)) {
            return 'Shift Regular';
        }

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $result = [];
        
        foreach ($days as $day) {
            if (isset($schedule[$day])) {
                $result[] = $day . ': ' . $schedule[$day];
            }
        }
        
        return implode(', ', $result);
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope a query to only include active employees.
     */
    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_active', true);
        });
    }

    /**
     * Scope a query to search employees.
     */
    public function scopeSearch($query, $search)
    {
        return $query->whereHas('user', function ($q) use ($search) {
            $q->where('full_name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone', 'LIKE', "%{$search}%");
        })->orWhere('employee_code', 'LIKE', "%{$search}%");
    }

    /**
     * Scope a query to filter by position.
     */
    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    // ============================================================
    // METHODS
    // ============================================================

    /**
     * Check if employee can be assigned as driver.
     */
    public function canBeDriver(): bool
    {
        return in_array($this->position, ['Driver', 'Staff', 'All']);
    }

    /**
     * Get the number of active deliveries for the employee.
     */
    public function getActiveDeliveriesCount(): int
    {
        return $this->deliveries()
            ->whereIn('status', ['assigned', 'picked', 'ontheway'])
            ->count();
    }

    /**
     * Check if employee is available for delivery.
     */
    public function isAvailableForDelivery(): bool
    {
        return $this->user->is_active 
            && $this->canBeDriver() 
            && $this->getActiveDeliveriesCount() < 3; // Max 3 active deliveries
    }

    /**
     * Get the employee's profile photo URL.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->user->profile_photo_url;
    }

    /**
     * Calculate monthly salary with bonuses.
     */
    public function calculateMonthlySalary(float $bonus = 0): float
    {
        return ($this->salary ?? 0) + $bonus;
    }
}