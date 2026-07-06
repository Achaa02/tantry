<!-- resources/js/Components/Public/PromoBanner.vue -->
<template>
    <section v-if="promotions && promotions.length > 0" class="py-12 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500">
        <div class="container mx-auto px-4">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white">Promo Spesial!</h2>
                <p class="text-white/90 mt-2">Dapatkan diskon menarik untuk pesanan Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    v-for="promo in promotions"
                    :key="promo.id"
                    class="bg-white/20 backdrop-blur-sm rounded-lg p-6 text-white hover:bg-white/30 transition-colors"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="font-bold text-xl">{{ promo.title }}</h3>
                            <p class="text-sm text-white/90 mt-1">{{ promo.excerpt }}</p>
                        </div>
                        <span class="text-3xl">🎉</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm bg-white/20 px-3 py-1 rounded-full">
                            {{ formatDate(promo.published_at) }}
                        </span>
                        <Link
                            :href="route('public.menu')"
                            class="px-4 py-1 bg-white text-orange-600 rounded-full text-sm font-medium hover:bg-gray-100 transition-colors"
                        >
                            Pesan Sekarang
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    promotions: {
        type: Array,
        default: () => [],
    },
});

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>