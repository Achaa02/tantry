<?php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Cek apakah user aktif
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi admin.');
        }

        // Jika tidak ada role yang dispesifikasi, izinkan akses
        if (empty($roles)) {
            return $next($request);
        }

        // Cek apakah user memiliki role yang diizinkan
        if (!$user->hasRole($roles)) {
            // Log unauthorized access attempt
            \Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
            ]);

            // Redirect berdasarkan role user
            $redirectRoute = $this->getRedirectRoute($user->role);
            
            return redirect()->route($redirectRoute)
                ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }

    /**
     * Get redirect route based on user role
     */
    private function getRedirectRoute(string $role): string
    {
        return match ($role) {
            'admin' => 'admin.dashboard',
            'employee' => 'employee.dashboard',
            'customer' => 'customer.dashboard',
            default => 'dashboard',
        };
    }
}