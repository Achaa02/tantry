<!-- resources/js/Pages/Auth/VerifyEmail.vue -->
<template>
    <GuestLayout>
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center animate-bounce">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-4">🎉 Email Berhasil Diverifikasi!</h1>
            
            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                Selamat! Akun Anda telah aktif. Sekarang Anda dapat menikmati semua fitur Ropizzumah.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <Link
                    :href="route('customer.dashboard')"
                    class="inline-flex items-center justify-center px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Ke Dashboard
                </Link>
                
                <Link
                    :href="route('customer.menu')"
                    class="inline-flex items-center justify-center px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Lihat Menu
                </Link>
            </div>

            <!-- Tips -->
            <div class="mt-8 p-4 bg-gray-50 rounded-lg max-w-md mx-auto">
                <p class="text-sm text-gray-600">
                    💡 <span class="font-medium">Tips:</span> 
                    Lengkapi profil Anda untuk mendapatkan pengalaman terbaik!
                </p>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
</script>