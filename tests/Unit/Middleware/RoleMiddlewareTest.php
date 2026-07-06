<?php
// tests/Unit/Middleware/RoleMiddlewareTest.php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\RoleMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    public function test_admin_can_access_admin_route()
    {
        $user = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($user)
            ->get('/admin/dashboard');
        
        $response->assertStatus(200);
    }

    public function test_customer_cannot_access_admin_route()
    {
        $user = User::factory()->create(['role' => 'customer']);
        
        $response = $this->actingAs($user)
            ->get('/admin/dashboard');
        
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Anda tidak memiliki akses ke halaman ini.');
    }

    public function test_inactive_user_cannot_access()
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'is_active' => false,
        ]);
        
        $response = $this->actingAs($user)
            ->get('/customer/dashboard');
        
        $response->assertRedirect('/login');
        $response->assertSessionHas('error', 'Akun Anda tidak aktif. Silakan hubungi admin.');
    }

    public function test_unverified_user_redirected_to_verification()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'role' => 'customer',
        ]);
        
        $response = $this->actingAs($user)
            ->get('/customer/dashboard');
        
        $response->assertRedirect('/email/verify');
    }
}