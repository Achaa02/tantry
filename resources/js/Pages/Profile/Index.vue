<!-- resources/js/Pages/Profile/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Profil Saya" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb -->
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li>
                            <Link :href="route('dashboard')" class="text-gray-500 hover:text-gray-700">
                                Dashboard
                            </Link>
                        </li>
                        <li>
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </li>
                        <li class="text-gray-700 font-medium">Profil Saya</li>
                    </ol>
                </nav>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <!-- Profile Card -->
                            <div class="p-6 text-center border-b">
                                <div class="relative inline-block">
                                    <img
                                        :src="user.profile_photo_url"
                                        :alt="user.full_name"
                                        class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg"
                                    />
                                    <span
                                        class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 border-2 border-white rounded-full"
                                        :class="user.is_active ? 'bg-green-400' : 'bg-gray-400'"
                                    ></span>
                                </div>
                                <h3 class="mt-3 font-semibold text-gray-900">{{ user.full_name }}</h3>
                                <p class="text-sm text-gray-500">{{ user.email }}</p>
                                <span
                                    class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium"
                                    :class="roleBadgeClass"
                                >
                                    {{ user.role_label }}
                                </span>
                            </div>

                            <!-- Navigation -->
                            <nav class="p-2">
                                <Link
                                    :href="route('profile.index')"
                                    class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors"
                                    :class="route().current('profile.index') ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50'"
                                >
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Profil Saya
                                </Link>

                                <Link
                                    :href="route('profile.edit')"
                                    class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors"
                                    :class="route().current('profile.edit') ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50'"
                                >
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit Profil
                                </Link>

                                <Link
                                    :href="route('profile.change-password')"
                                    class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors"
                                    :class="route().current('profile.change-password') ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50'"
                                >
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Ubah Password
                                </Link>
                            </nav>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="lg:col-span-3 space-y-6">
                        <!-- Stats Cards -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <StatCard
                                label="Total Pesanan"
                                :value="stats.total_orders"
                                icon="shopping-bag"
                                color="blue"
                            />
                            <StatCard
                                label="Total Belanja"
                                :value="formatPrice(stats.total_spent)"
                                icon="currency"
                                color="green"
                            />
                            <StatCard
                                label="Poin Loyalitas"
                                :value="stats.loyalty_points"
                                icon="star"
                                color="purple"
                            />
                            <StatCard
                                label="Bergabung Sejak"
                                :value="stats.member_since"
                                icon="calendar"
                                color="orange"
                            />
                        </div>

                        <!-- Customer Specific: Loyalty Card -->
                        <LoyaltyCard
                            v-if="user.role === 'customer' && user.customer"
                            :points="user.customer.loyalty_points"
                            :level="user.customer.loyalty_level"
                            :pointsToNext="user.customer.points_to_next_level"
                            :discount="user.customer.loyalty_discount"
                        />

                        <!-- Orders History -->
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h3>
                                <Link
                                    :href="route('customer.orders.index')"
                                    class="text-sm text-primary-600 hover:text-primary-900 font-medium"
                                >
                                    Lihat Semua →
                                </Link>
                            </div>

                            <div v-if="recentOrders.length > 0" class="divide-y divide-gray-200">
                                <div
                                    v-for="order in recentOrders"
                                    :key="order.id"
                                    class="px-6 py-4 hover:bg-gray-50 transition-colors"
                                >
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="flex items-center gap-3">
                                                <span class="font-medium text-gray-900">
                                                    #{{ order.order_number }}
                                                </span>
                                                <StatusBadge :status="order.status" />
                                            </div>
                                            <div class="mt-1 text-sm text-gray-500">
                                                {{ formatDate(order.order_date) }}
                                            </div>
                                            <div class="mt-1 text-sm text-gray-500">
                                                {{ order.items_count }} item
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-semibold text-gray-900">
                                                Rp {{ formatPrice(order.total) }}
                                            </div>
                                            <Link
                                                :href="route('customer.orders.show', order.id)"
                                                class="text-sm text-primary-600 hover:text-primary-900"
                                            >
                                                Detail
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="px-6 py-8 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <p class="mt-2 text-gray-500">Belum ada pesanan</p>
                                <Link
                                    :href="route('customer.menu')"
                                    class="mt-2 inline-block text-sm text-primary-600 hover:text-primary-900"
                                >
                                    Mulai Pesan →
                                </Link>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <ActivityLog :activities="recentActivities" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/Profile/StatCard.vue';
import LoyaltyCard from '@/Components/Profile/LoyaltyCard.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import ActivityLog from '@/Components/Profile/ActivityLog.vue';

const page = usePage();
const user = page.props.auth.user;

const props = defineProps({
    stats: Object,
    recentOrders: Array,
    recentActivities: Array,
});

const roleBadgeClass = computed(() => {
    const classes = {
        admin: 'bg-red-100 text-red-700',
        employee: 'bg-blue-100 text-blue-700',
        customer: 'bg-green-100 text-green-700',
    };
    return classes[user.role] || 'bg-gray-100 text-gray-700';
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>