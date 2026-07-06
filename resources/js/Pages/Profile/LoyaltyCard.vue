<!-- resources/js/Components/Profile/LoyaltyCard.vue -->
<template>
    <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg shadow-sm p-6 text-white">
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="font-semibold">Loyalitas {{ level }}</span>
                </div>
                <p class="mt-2 text-3xl font-bold">{{ points }} Poin</p>
                <p class="text-sm text-primary-100">
                    {{ pointsToNext > 0 ? `${pointsToNext} poin lagi ke level berikutnya` : 'Level tertinggi! 🏆' }}
                </p>
            </div>
            <div class="text-right">
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1">
                    <span class="text-sm font-medium">Diskon</span>
                    <span class="block text-2xl font-bold">{{ discount }}%</span>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mt-4">
            <div class="bg-primary-400 bg-opacity-30 rounded-full h-2 overflow-hidden">
                <div
                    class="bg-white h-2 rounded-full transition-all duration-500"
                    :style="{ width: progressPercentage + '%' }"
                ></div>
            </div>
            <div class="mt-1 flex justify-between text-xs text-primary-200">
                <span>Bronze</span>
                <span>Silver</span>
                <span>Gold</span>
                <span>Platinum</span>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="bg-white bg-opacity-10 rounded-lg p-2 text-center">
                <p class="text-xs text-primary-200">Total Pesanan</p>
                <p class="font-semibold">{{ totalOrders }}</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-2 text-center">
                <p class="text-xs text-primary-200">Total Belanja</p>
                <p class="font-semibold">Rp {{ formatPrice(totalSpent) }}</p>
            </div>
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
});

const progressPercentage = computed(() => {
    const levels = { Bronze: 25, Silver: 50, Gold: 75, Platinum: 100 };
    return levels[props.level] || 0;
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};
</script>