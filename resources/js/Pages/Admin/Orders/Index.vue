<!-- resources/js/Pages/Admin/Orders/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Pesanan" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Pesanan</h1>
                        <p class="text-sm text-gray-600">Kelola semua pesanan pelanggan</p>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <button
                            @click="exportOrders"
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Status Tabs -->
                <div class="bg-white rounded-lg shadow mb-6 overflow-x-auto">
                    <div class="flex p-1">
                        <button
                            v-for="status in statusTabs"
                            :key="status.value"
                            @click="setStatusFilter(status.value)"
                            class="px-4 py-2 text-sm font-medium rounded-lg transition-colors whitespace-nowrap"
                            :class="[
                                filters.status === status.value
                                    ? 'bg-primary-600 text-white'
                                    : 'text-gray-600 hover:bg-gray-100'
                            ]"
                        >
                            {{ status.label }}
                            <span
                                class="ml-1 px-2 py-0.5 text-xs rounded-full"
                                :class="filters.status === status.value ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-600'"
                            >
                                {{ statusCounts[status.value] || 0 }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    v-model="filters.search"
                                    type="text"
                                    class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Cari order # atau pelanggan..."
                                    @input="applyFilters"
                                />
                            </div>
                        </div>

                        <!-- Type Filter -->
                        <div>
                            <select
                                v-model="filters.type"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Tipe</option>
                                <option value="dine_in">Makan di Tempat</option>
                                <option value="takeaway">Bawa Pulang</option>
                                <option value="delivery">Delivery</option>
                            </select>
                        </div>

                        <!-- Payment Status -->
                        <div>
                            <select
                                v-model="filters.payment_status"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Pembayaran</option>
                                <option value="unpaid">Belum Bayar</option>
                                <option value="paid">Lunas</option>
                                <option value="refunded">Dikembalikan</option>
                            </select>
                        </div>

                        <!-- Date Range -->
                        <div class="flex gap-2">
                            <input
                                v-model="filters.date_from"
                                type="date"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            />
                            <input
                                v-model="filters.date_to"
                                type="date"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            />
                        </div>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <button
                            @click="resetFilters"
                            class="text-sm text-gray-500 hover:text-gray-700"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Order
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pembayaran
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Waktu
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="loading">
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <LoadingSpinner text="Memuat pesanan..." />
                                    </td>
                                </tr>
                                <tr v-else-if="orders.data?.length === 0">
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                            </svg>
                                            <p class="text-gray-500 font-medium">Belum ada pesanan</p>
                                            <p class="text-sm text-gray-400 mt-1">Pesanan akan muncul setelah pelanggan melakukan checkout</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="order in orders.data"
                                    :key="order.id"
                                    class="hover:bg-gray-50 transition-colors"
                                >
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-gray-900">#{{ order.order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ order.items_count || 0 }} item</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-900">{{ order.customer?.user?.full_name || 'Guest' }}</p>
                                        <p class="text-xs text-gray-500">{{ order.customer?.user?.email || '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600">{{ order.type_label }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-900">
                                            Rp {{ formatPrice(order.total) }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <StatusBadge :status="order.status" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <StatusBadge :status="order.payment_status" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600">{{ formatDate(order.created_at) }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <Link
                                            :href="route('admin.orders.show', order.id)"
                                            class="inline-flex items-center px-3 py-1.5 text-sm bg-primary-600 text-white rounded hover:bg-primary-700 transition-colors"
                                        >
                                            Detail
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <Pagination :links="orders.links" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';
import Pagination from '@/Components/Common/Pagination.vue';

const props = defineProps({
    orders: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    statusCounts: {
        type: Object,
        default: () => ({}),
    },
});

const loading = ref(false);

const statusTabs = [
    { value: '', label: 'Semua' },
    { value: 'pending', label: 'Menunggu' },
    { value: 'confirmed', label: 'Dikonfirmasi' },
    { value: 'preparing', label: 'Dimasak' },
    { value: 'ready', label: 'Siap' },
    { value: 'delivering', label: 'Diantar' },
    { value: 'completed', label: 'Selesai' },
    { value: 'cancelled', label: 'Dibatalkan' },
];

const localFilters = ref({
    status: props.filters.status || '',
    search: props.filters.search || '',
    type: props.filters.type || '',
    payment_status: props.filters.payment_status || '',
    date_from: props.filters.date_from || '',
    date_to: props.filters.date_to || '',
});

const setStatusFilter = (status) => {
    localFilters.value.status = status;
    applyFilters();
};

const applyFilters = () => {
    loading.value = true;
    router.get(
        route('admin.orders.index'),
        localFilters.value,
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const resetFilters = () => {
    localFilters.value = {
        status: '',
        search: '',
        type: '',
        payment_status: '',
        date_from: '',
        date_to: '',
    };
    applyFilters();
};

const exportOrders = () => {
    router.get(route('admin.orders.export'), localFilters.value);
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const formatDate = (date) => {
    return new Date(date).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

// Watch for external filter changes
watch(() => props.filters, (newFilters) => {
    localFilters.value = {
        status: newFilters.status || '',
        search: newFilters.search || '',
        type: newFilters.type || '',
        payment_status: newFilters.payment_status || '',
        date_from: newFilters.date_from || '',
        date_to: newFilters.date_to || '',
    };
}, { deep: true });
</script>