<!-- resources/js/Components/Profile/LoyaltyCard.vue -->
<template>
    <div class="relative overflow-hidden rounded-lg">
        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-600 via-primary-500 to-purple-600"></div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-16 -mb-16"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>

        <div class="relative p-6 text-white">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="font-semibold text-lg">Loyalitas {{ level }}</span>
                    </div>
                    
                    <div class="mt-3">
                        <p class="text-3xl md:text-4xl font-bold">{{ formatPoints(points) }}</p>
                        <p class="text-sm text-primary-100">Total Poin</p>
                    </div>
                </div>

                <!-- Discount Badge -->
                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2 text-center border border-white/20">
                    <p class="text-xs text-primary-200">Diskon</p>
                    <p class="text-2xl font-bold">{{ discount }}%</p>
                </div>
            </div>

            <!-- Progress to Next Level -->
            <div v-if="pointsToNext > 0" class="mt-4">
                <div class="flex justify-between text-sm">
                    <span>{{ pointsToNext }} poin lagi ke level berikutnya</span>
                    <span class="font-medium">{{ nextLevel }}</span>
                </div>
                <div class="mt-1 h-2 bg-primary-400/30 rounded-full overflow-hidden">
                    <div
                        class="h-full bg-gradient-to-r from-yellow-300 to-yellow-500 rounded-full transition-all duration-700"
                        :style="{ width: progressPercentage + '%' }"
                    ></div>
                </div>
            </div>

            <div v-else class="mt-4">
                <div class="flex items-center gap-2 text-yellow-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Level Tertinggi! 🏆</span>
                </div>
                <p class="text-sm text-primary-100 mt-1">Anda telah mencapai level tertinggi loyalitas</p>
            </div>

            <!-- Quick Stats -->
            <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 text-center">
                    <p class="text-xs text-primary-200">Total Pesanan</p>
                    <p class="font-semibold">{{ totalOrders }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 text-center">
                    <p class="text-xs text-primary-200">Total Belanja</p>
                    <p class="font-semibold">Rp {{ formatPrice(totalSpent) }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 text-center">
                    <p class="text-xs text-primary-200">Review</p>
                    <p class="font-semibold">{{ totalReviews || 0 }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 text-center">
                    <p class="text-xs text-primary-200">Poin Digunakan</p>
                    <p class="font-semibold">{{ pointsUsed || 0 }}</p>
                </div>
            </div>

            <!-- Redeem Button -->
            <div class="mt-4 flex gap-3">
                <button
                    @click="$emit('redeem')"
                    :disabled="points < 50"
                    class="flex-1 px-4 py-2 bg-white text-primary-600 rounded-lg font-medium hover:bg-primary-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Tukar Poin
                </button>
                <button
                    @click="$emit('history')"
                    class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-lg font-medium hover:bg-white/30 transition-colors"
                >
                    Riwayat
                </button>
            </div>

            <!-- Info Text -->
            <p class="mt-2 text-xs text-primary-200 text-center">
                💡 1 poin = Rp 100. Minimal 50 poin untuk penukaran
            </p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    points: {
        type: Number,
        default: 0,
    },
    level: {
        type: String,
        default: 'Regular',
    },
    pointsToNext: {
        type: Number,
        default: 0,
    },
    discount: {
        type: Number,
        default: 0,
    },
    totalOrders: {
        type: Number,
        default: 0,
    },
    totalSpent: {
        type: Number,
        default: 0,
    },
    totalReviews: {
        type: Number,
        default: 0,
    },
    pointsUsed: {
        type: Number,
        default: 0,
    },
});

defineEmits(['redeem', 'history']);

const levels = [
    { name: 'Bronze', icon: '🥉', minPoints: 0 },
    { name: 'Silver', icon: '🥈', minPoints: 50 },
    { name: 'Gold', icon: '🥇', minPoints: 200 },
    { name: 'Platinum', icon: '💎', minPoints: 500 },
];

const nextLevel = computed(() => {
    const currentIndex = levels.findIndex(l => l.name === props.level);
    if (currentIndex === levels.length - 1) return 'Max Level';
    return levels[currentIndex + 1].name;
});

const progressPercentage = computed(() => {
    const currentIndex = levels.findIndex(l => l.name === props.level);
    const nextIndex = currentIndex + 1;
    
    if (nextIndex >= levels.length) return 100;
    
    const currentMin = levels[currentIndex].minPoints;
    const nextMin = levels[nextIndex].minPoints;
    const range = nextMin - currentMin;
    const progress = props.points - currentMin;
    
    return Math.min((progress / range) * 100, 100);
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const formatPoints = (points) => {
    return new Intl.NumberFormat('id-ID').format(points);
};
</script>