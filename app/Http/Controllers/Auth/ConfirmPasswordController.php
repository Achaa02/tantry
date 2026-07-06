<?php
// app/Http/Controllers/Auth/ConfirmPasswordController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ConfirmPasswordController extends Controller
{
    /**
     * Show the password confirmation form.
     */
    public function showConfirmForm()
    {
        return Inertia::render('Auth/ConfirmPassword');
    }

    /**
     * Confirm the user's password.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        session(['auth.password_confirmed_at' => time()]);

        return redirect()->intended('/dashboard');
    }
}