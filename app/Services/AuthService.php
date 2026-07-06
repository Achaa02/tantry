<?php
// app/Services/AuthService.php

namespace App\Services;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register a new user.
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'role' => 'customer',
            ]);

            Customer::create([
                'user_id' => $user->id,
            ]);

            $user->sendEmailVerificationNotification();

            return $user;
        });
    }

    /**
     * Login a user.
     */
    public function login(array $credentials, bool $remember = false): ?User
    {
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            if (!$user->is_active) {
                Auth::logout();
                throw new \Exception('Akun Anda tidak aktif. Silakan hubungi admin.');
            }

            $user->updateLastLogin();
            session()->regenerate();

            return $user;
        }

        return null;
    }

    /**
     * Logout a user.
     */
    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
    }

    /**
     * Change user password.
     */
    public function changePassword(User $user, string $newPassword): void
    {
        $user->password = Hash::make($newPassword);
        $user->save();
    }

    /**
     * Update user profile.
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->update([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        if (isset($data['profile_image']) && $data['profile_image'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['profile_image']->store('profile-images', 'public');
            $user->profile_image = $path;
            $user->save();
        }

        return $user;
    }
}