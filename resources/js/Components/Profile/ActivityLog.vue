<!-- resources/js/Components/Profile/ActivityLog.vue -->
<template>
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terakhir</h3>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ activities.length }} aktivitas terbaru
                </p>
            </div>
            
            <button
                v-if="activities.length > 0 && showViewAll"
                @click="$emit('viewAll')"
                class="text-sm text-primary-600 hover:text-primary-900 font-medium"
            >
                Lihat Semua →
            </button>
        </div>

        <div v-if="activities.length > 0" class="divide-y divide-gray-100 max-h-[400px] overflow-y-auto">
            <div
                v-for="(activity, index) in activities"
                :key="activity.id || index"
                class="px-6 py-3.5 hover:bg-gray-50 transition-colors group"
            >
                <div class="flex items-start gap-3">
                    <!-- Icon -->
                    <div
                        class="p-2 rounded-lg flex-shrink-0 transition-colors"
                        :class="getActivityIconClass(activity.type)"
                    >
                        <component :is="getActivityIcon(activity.type)" class="w-4 h-4" />
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm text-gray-900">{{ getDescription(activity) }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-gray-500">
                                        {{ timeAgo(activity.created_at) }}
                                    </span>
                                    <span
                                        v-if="activity.status"
                                        class="text-[10px] px-1.5 py-0.5 rounded-full"
                                        :class="getStatusClass(activity.status)"
                                    >
                                        {{ getStatusLabel(activity.status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <span
                                v-if="activity.amount"
                                class="text-sm font-medium text-gray-900 flex-shrink-0"
                            >
                                Rp {{ formatPrice(activity.amount) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="px-6 py-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="mt-2 text-gray-500">Belum ada aktivitas</p>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    activities: {
        type: Array,
        default: () => [],
    },
    showViewAll: {
        type: Boolean,
        default: true,
    },
});

defineEmits(['viewAll']);

const getActivityIcon = (type) => {
    const icons = {
        order: OrderIcon,
        payment: PaymentIcon,
        reservation: ReservationIcon,
        review: ReviewIcon,
        login: LoginIcon,
        update: UpdateIcon,
    };
    return icons[type] || UpdateIcon;
};

const getActivityIconClass = (type) => {
    const classes = {
        order: 'bg-blue-100 text-blue-600',
        payment: 'bg-green-100 text-green-600',
        reservation: 'bg-purple-100 text-purple-600',
        review: 'bg-yellow-100 text-yellow-600',
        login: 'bg-gray-100 text-gray-600',
        update: 'bg-orange-100 text-orange-600',
    };
    return classes[type] || 'bg-gray-100 text-gray-600';
};

const getDescription = (activity) => {
    if (activity.description) return activity.description;
    if (activity.type === 'order') return `Pesanan #${activity.order_number} ${activity.status || 'dibuat'}`;
    if (activity.type === 'payment') return `Pembayaran ${activity.status || 'diproses'}`;
    if (activity.type === 'reservation') return `Reservasi ${activity.status || 'dibuat'}`;
    if (activity.type === 'review') return `Ulasan ${activity.rating || ''} bintang`;
    if (activity.type === 'login') return 'Login ke akun';
    return 'Aktivitas';
};

const getStatusClass = (status) => {
    const classes = {
        pending: 'bg-yellow-100 text-yellow-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
        confirmed: 'bg-blue-100 text-blue-800',
        paid: 'bg-green-100 text-green-800',
        failed: 'bg-red-100 text-red-800',
        delivered: 'bg-green-100 text-green-800',
        preparing: 'bg-purple-100 text-purple-800',
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status) => {
    const labels = {
        pending: 'Menunggu',
        completed: 'Selesai',
        cancelled: 'Dibatalkan',
        confirmed: 'Dikonfirmasi',
        paid: 'Lunas',
        failed: 'Gagal',
        delivered: 'Terkirim',
        preparing: 'Dimasak',
    };
    return labels[status] || status;
};

const timeAgo = (date) => {
    if (!date) return 'Baru saja';
    const diff = Math.floor((new Date() - new Date(date)) / 1000);
    
    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff / 60) + ' menit yang lalu';
    if (diff < 86400) return Math.floor(diff / 3600) + ' jam yang lalu';
    if (diff < 604800) return Math.floor(diff / 86400) + ' hari yang lalu';
    return new Date(date).toLocaleDateString('id-ID');
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

// Icon Components
const OrderIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>`
};

const PaymentIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>`
};

const ReservationIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`
};

const ReviewIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>`
};

const LoginIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>`
};

const UpdateIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>`
};
</script>