<!-- resources/js/Components/Public/Statistics.vue -->
<template>
    <section class="py-12 bg-primary-600 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold">{{ formatNumber(stats.total_customers || 0) }}</div>
                    <p class="mt-2 text-primary-100">Pelanggan Puas</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold">{{ formatNumber(stats.total_orders || 0) }}</div>
                    <p class="mt-2 text-primary-100">Pesanan Selesai</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold">{{ formatNumber(stats.total_menus || 0) }}</div>
                    <p class="mt-2 text-primary-100">Menu Tersedia</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold">{{ formatNumber(stats.total_reviews || 0) }}</div>
                    <p class="mt-2 text-primary-100">Ulasan Positif</p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_customers: 0,
            total_orders: 0,
            total_menus: 0,
            total_reviews: 0,
        }),
    },
});

const formatNumber = (num) => {
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num;
};
</script>