<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Inertia\Inertia;

class RegisterController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle registration request.
     */
    public function register(RegisterRequest $request)
    {
        try {
            $user = $this->authService->register($request->validated());

            auth()->login($user);

            return redirect()->route('verification.notice')
                ->with('success', 'Registrasi berhasil! Silakan verifikasi email Anda.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => $e->getMessage(),
            ])->withInput();
        }
    }
}