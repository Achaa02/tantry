<!-- resources/js/Components/Admin/RecentOrders.vue -->
<template>
    <div>
        <div v-if="orders.length > 0" class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr
                        v-for="order in orders"
                        :key="order.id"
                        class="hover:bg-gray-50 transition-colors"
                    >
                        <td class="px-4 py-2">
                            <span class="text-sm font-medium text-gray-900">#{{ order.order_number }}</span>
                        </td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-2">
                                <img
                                    :src="order.customer?.user?.profile_photo_url || '/images/default-avatar.png'"
                                    alt=""
                                    class="w-6 h-6 rounded-full object-cover"
                                />
                                <span class="text-sm text-gray-600">{{ order.customer_name || order.customer?.user?.full_name || 'Guest' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            <span class="text-sm font-semibold text-gray-900">Rp {{ formatPrice(order.total) }}</span>
                        </td>
                        <td class="px-4 py-2">
                            <StatusBadge :status="order.status" />
                        </td>
                        <td class="px-4 py-2">
                            <span class="text-sm text-gray-500">{{ timeAgo(order.created_at) }}</span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <Link
                                :href="route('admin.orders.show', order.id)"
                                class="text-sm text-primary-600 hover:text-primary-900"
                            >
                                Detail
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div v-else class="text-center py-8 text-gray-500">
            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p>Belum ada pesanan</p>
            <p class="text-sm">Pesanan akan muncul setelah pelanggan melakukan checkout</p>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/Components/Common/StatusBadge.vue';

const props = defineProps({
    orders: {
        type: Array,
        default: () => [],
    },
    showViewAll: {
        type: Boolean,
        default: true,
    },
});

defineEmits(['viewAll']);

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const timeAgo = (date) => {
    if (!date) return 'Baru saja';
    const diff = Math.floor((new Date() - new Date(date)) / 1000);

    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff / 60) + ' menit yang lalu';
    if (diff < 86400) return Math.floor(diff / 3600) + ' jam yang lalu';
    if (diff < 604800) return Math.floor(diff / 86400) + ' hari yang lalu';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>