<?php
// app/Http/Middleware/VerifiedMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifiedMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Cek apakah user sudah login
        if (!$user) {
            return redirect()->route('login');
        }

        // Cek apakah user sudah verifikasi email
        if (!$user->hasVerifiedEmail()) {
            // Jika request adalah API, return JSON response
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Email belum diverifikasi.',
                    'status' => 'unverified',
                ], 403);
            }

            // Redirect ke halaman verifikasi
            return redirect()->route('verification.notice')
                ->with('warning', 'Silakan verifikasi email Anda terlebih dahulu.');
        }

        return $next($request);
    }
}