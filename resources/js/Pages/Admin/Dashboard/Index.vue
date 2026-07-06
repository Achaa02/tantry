<!-- resources/js/Pages/Admin/Dashboard/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Dashboard Admin" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Page Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-sm text-gray-600">Selamat datang, Admin!</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                    <StatsCard
                        title="Pesanan Hari Ini"
                        :value="stats.total_orders"
                        icon="shopping-bag"
                        color="blue"
                    />
                    <StatsCard
                        title="Pendapatan"
                        :value="formatPrice(stats.total_revenue)"
                        icon="currency"
                        color="green"
                    />
                    <StatsCard
                        title="Pelanggan"
                        :value="stats.total_customers"
                        icon="users"
                        color="purple"
                    />
                    <StatsCard
                        title="Menu"
                        :value="stats.total_menus"
                        icon="menu"
                        color="orange"
                    />
                    <StatsCard
                        title="Pesanan Pending"
                        :value="stats.pending_orders"
                        icon="clock"
                        color="yellow"
                    />
                    <StatsCard
                        title="Stok Menipis"
                        :value="stats.low_stock_menus"
                        icon="alert"
                        color="red"
                    />
                </div>

                <!-- Weekly Comparison -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Pendapatan Minggu Ini</p>
                            <p class="text-2xl font-bold text-gray-900">
                                Rp {{ formatPrice(weeklyComparison.this_week) }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium"
                                :class="weeklyComparison.trend === 'up' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                            >
                                <svg
                                    v-if="weeklyComparison.trend === 'up'"
                                    class="w-4 h-4 mr-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                </svg>
                                <svg
                                    v-else
                                    class="w-4 h-4 mr-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                                {{ weeklyComparison.percentage > 0 ? '+' : '' }}{{ weeklyComparison.percentage }}%
                            </span>
                            <p class="text-xs text-gray-500 mt-1">vs minggu lalu</p>
                        </div>
                    </div>
                </div>

                <!-- Sales Chart & Top Menus -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Sales Chart -->
                    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Penjualan 7 Hari Terakhir</h3>
                        <SalesChart :data="salesData" />
                    </div>

                    <!-- Top Menus -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Terlaris</h3>
                        <div v-if="topMenus.length > 0" class="space-y-4">
                            <div
                                v-for="(menu, index) in topMenus"
                                :key="menu.id"
                                class="flex items-center gap-3"
                            >
                                <span class="text-sm font-bold text-gray-400 w-6">
                                    #{{ index + 1 }}
                                </span>
                                <img
                                    :src="menu.image || '/images/default-menu.jpg'"
                                    :alt="menu.name"
                                    class="w-10 h-10 rounded-full object-cover"
                                />
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ menu.name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ menu.total_sold }} terjual
                                    </p>
                                </div>
                                <span class="text-sm font-semibold text-primary-600">
                                    Rp {{ formatPrice(menu.total_revenue) }}
                                </span>
                            </div>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500">
                            Belum ada data penjualan
                        </div>
                    </div>
                </div>

                <!-- Order Status & Recent Orders -->
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <!-- Order Status Distribution -->
                    <div class="lg:col-span-1 bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pesanan</h3>
                        <div class="space-y-3">
                            <div
                                v-for="status in orderStatus"
                                :key="status.status"
                                class="flex items-center justify-between"
                            >
                                <div class="flex items-center gap-2">
                                    <span
                                        class="w-3 h-3 rounded-full"
                                        :class="{
                                            'bg-yellow-400': status.color === 'yellow',
                                            'bg-blue-400': status.color === 'blue',
                                            'bg-purple-400': status.color === 'purple',
                                            'bg-indigo-400': status.color === 'indigo',
                                            'bg-orange-400': status.color === 'orange',
                                            'bg-green-400': status.color === 'green',
                                            'bg-red-400': status.color === 'red',
                                        }"
                                    ></span>
                                    <span class="text-sm text-gray-700">{{ status.label }}</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">
                                    {{ status.total }}
                                    <span class="text-xs text-gray-500 font-normal">
                                        ({{ status.percentage }}%)
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="lg:col-span-3 bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h3>
                            <Link
                                :href="route('admin.orders.index')"
                                class="text-sm text-primary-600 hover:text-primary-900"
                            >
                                Lihat Semua →
                            </Link>
                        </div>
                        <RecentOrders :orders="recentOrders" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatsCard from '@/Components/Admin/StatsCard.vue';
import SalesChart from '@/Components/Admin/SalesChart.vue';
import RecentOrders from '@/Components/Admin/RecentOrders.vue';

defineProps({
    stats: Object,
    salesData: Array,
    topMenus: Array,
    recentOrders: Array,
    orderStatus: Array,
    weeklyComparison: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};
</script>