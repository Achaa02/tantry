<!-- resources/js/Components/Common/StatusBadge.vue -->
<template>
    <span
        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
        :class="badgeClass"
    >
        <span
            v-if="showDot"
            class="w-1.5 h-1.5 mr-1.5 rounded-full"
            :class="dotClass"
        ></span>
        {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
    showDot: {
        type: Boolean,
        default: true,
    },
    customLabel: {
        type: String,
        default: null,
    },
});

const statusMap = {
    // Order Status
    pending: { label: 'Menunggu', class: 'bg-yellow-100 text-yellow-800', dot: 'bg-yellow-400' },
    confirmed: { label: 'Dikonfirmasi', class: 'bg-blue-100 text-blue-800', dot: 'bg-blue-400' },
    preparing: { label: 'Dimasak', class: 'bg-purple-100 text-purple-800', dot: 'bg-purple-400' },
    ready: { label: 'Siap', class: 'bg-indigo-100 text-indigo-800', dot: 'bg-indigo-400' },
    delivering: { label: 'Diantar', class: 'bg-orange-100 text-orange-800', dot: 'bg-orange-400' },
    completed: { label: 'Selesai', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    cancelled: { label: 'Dibatalkan', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    refunded: { label: 'Dikembalikan', class: 'bg-gray-100 text-gray-800', dot: 'bg-gray-400' },
    
    // Reservation Status
    seated: { label: 'Sedang Makan', class: 'bg-teal-100 text-teal-800', dot: 'bg-teal-400' },
    'no_show': { label: 'Tidak Datang', class: 'bg-gray-100 text-gray-800', dot: 'bg-gray-400' },
    
    // Payment Status
    unpaid: { label: 'Belum Bayar', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    paid: { label: 'Lunas', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    failed: { label: 'Gagal', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    refunded_payment: { label: 'Dikembalikan', class: 'bg-gray-100 text-gray-800', dot: 'bg-gray-400' },
    
    // Delivery Status
    waiting: { label: 'Menunggu', class: 'bg-gray-100 text-gray-800', dot: 'bg-gray-400' },
    assigned: { label: 'Ditugaskan', class: 'bg-blue-100 text-blue-800', dot: 'bg-blue-400' },
    picked: { label: 'Diambil', class: 'bg-purple-100 text-purple-800', dot: 'bg-purple-400' },
    ontheway: { label: 'Dalam Perjalanan', class: 'bg-orange-100 text-orange-800', dot: 'bg-orange-400' },
    arrived: { label: 'Tiba', class: 'bg-teal-100 text-teal-800', dot: 'bg-teal-400' },
    delivered: { label: 'Terkirim', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    
    // User Status
    active: { label: 'Aktif', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    inactive: { label: 'Tidak Aktif', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    
    // Menu Status
    available: { label: 'Tersedia', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    unavailable: { label: 'Tidak Tersedia', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    
    // Promo Status
    promo_active: { label: 'Aktif', class: 'bg-green-100 text-green-800', dot: 'bg-green-400' },
    promo_inactive: { label: 'Tidak Aktif', class: 'bg-red-100 text-red-800', dot: 'bg-red-400' },
    promo_expired: { label: 'Kadaluarsa', class: 'bg-gray-100 text-gray-800', dot: 'bg-gray-400' },
};

const badgeInfo = computed(() => {
    const info = statusMap[props.status];
    if (info) {
        return info;
    }
    // Default fallback
    return {
        label: props.customLabel || props.status || 'Unknown',
        class: 'bg-gray-100 text-gray-800',
        dot: 'bg-gray-400'
    };
});

const label = computed(() => {
    return props.customLabel || badgeInfo.value.label;
});

const badgeClass = computed(() => badgeInfo.value.class);
const dotClass = computed(() => badgeInfo.value.dot);
</script>
