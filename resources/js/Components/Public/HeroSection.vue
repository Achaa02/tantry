<!-- resources/js/Components/Public/HeroSection.vue -->
<template>
    <section class="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3"></div>
            <div class="absolute top-1/2 left-1/2 w-48 h-48 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        </div>

        <div class="container mx-auto px-4 py-16 md:py-24 relative">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <!-- Left Content -->
                <div>
                    <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 text-sm font-medium mb-4">
                        🍕 Pizza & Pasta Terbaik
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                        Nikmati <span class="text-yellow-300">Lezatnya</span>
                        <br>Pizza & Pasta
                    </h1>
                    <p class="text-lg text-white/90 mb-6 max-w-lg">
                        Rasakan kelezatan pizza dan pasta autentik dengan bahan-bahan segar berkualitas. 
                        Pesan sekarang dan nikmati promo spesial!
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <Link
                            :href="route('public.menu')"
                            class="px-6 py-3 bg-white text-primary-600 rounded-lg font-semibold hover:bg-gray-100 transition-colors flex items-center"
                        >
                            Lihat Menu
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </Link>
                        <Link
                            v-if="!auth.user"
                            :href="route('register')"
                            class="px-6 py-3 bg-primary-500/30 backdrop-blur-sm border border-white/30 text-white rounded-lg font-semibold hover:bg-primary-500/40 transition-colors"
                        >
                            Daftar Sekarang
                        </Link>
                        <Link
                            v-else
                            :href="route('customer.menu')"
                            class="px-6 py-3 bg-primary-500/30 backdrop-blur-sm border border-white/30 text-white rounded-lg font-semibold hover:bg-primary-500/40 transition-colors"
                        >
                            Pesan Sekarang
                        </Link>
                    </div>

                    <!-- Stats -->
                    <div class="mt-8 flex gap-6">
                        <div>
                            <p class="text-2xl font-bold">500+</p>
                            <p class="text-sm text-white/80">Menu Tersedia</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">10K+</p>
                            <p class="text-sm text-white/80">Pelanggan Puas</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">4.8★</p>
                            <p class="text-sm text-white/80">Rating Pelanggan</p>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Hero Image -->
                <div class="relative">
                    <div class="relative z-10">
                        <img
                            src="/images/hero-pizza.png"
                            alt="Delicious Pizza"
                            class="w-full max-w-lg mx-auto animate-float"
                            loading="lazy"
                        />
                    </div>
                    
                    <!-- Floating Badges -->
                    <div class="absolute top-10 right-0 bg-white/90 backdrop-blur-sm rounded-lg shadow-lg p-3 animate-bounce-slow">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">⭐</span>
                            <div>
                                <p class="text-sm font-bold text-gray-900">4.8</p>
                                <p class="text-xs text-gray-500">Rating</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute bottom-20 left-0 bg-white/90 backdrop-blur-sm rounded-lg shadow-lg p-3 animate-bounce-slow-delay">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🚀</span>
                            <div>
                                <p class="text-sm font-bold text-gray-900">30 Menit</p>
                                <p class="text-xs text-gray-500">Pengiriman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const auth = computed(() => page.props.auth);
</script>

<style scoped>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes bounce-slow {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-bounce-slow {
    animation: bounce-slow 2s ease-in-out infinite;
}

.animate-bounce-slow-delay {
    animation: bounce-slow 2s ease-in-out infinite 1s;
}
</style>