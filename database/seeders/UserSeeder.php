<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. ADMIN
        // ==========================================
        $admin = User::updateOrCreate(
            ['email' => 'admin@ropizzumah.com'],
            [
                'full_name' => 'Admin Ropizzumah',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'role' => 'admin',
                'is_active' => true,                
            ]
        );
    }
}