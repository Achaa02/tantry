<!-- resources/js/Pages/Admin/Reservations/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Reservasi" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Reservasi</h1>
                        <p class="text-sm text-gray-600">Kelola semua reservasi pelanggan</p>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <input
                            v-model="filterDate"
                            type="date"
                            class="block w-full sm:w-auto border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                            @change="applyFilters"
                        />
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

                <!-- Search -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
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
                                    placeholder="Cari kode reservasi atau pelanggan..."
                                    @input="applyFilters"
                                />
                            </div>
                        </div>
                        <button
                            @click="resetFilters"
                            class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Reservations Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kode
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal & Waktu
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Meja
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tamu
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="loading">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <LoadingSpinner text="Memuat reservasi..." />
                                    </td>
                                </tr>
                                <tr v-else-if="reservations.data?.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="text-gray-500 font-medium">Belum ada reservasi</p>
                                            <p class="text-sm text-gray-400 mt-1">Reservasi akan muncul setelah pelanggan membuat reservasi</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="reservation in reservations.data"
                                    :key="reservation.id"
                                    class="hover:bg-gray-50 transition-colors"
                                >
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-gray-900">{{ reservation.code }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-900">{{ reservation.customer?.user?.full_name || 'Guest' }}</p>
                                        <p class="text-xs text-gray-500">{{ reservation.customer?.user?.phone || '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-900">{{ formatDate(reservation.date) }}</p>
                                        <p class="text-xs text-gray-500">{{ reservation.time }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600">
                                            {{ reservation.table?.number || 'Belum ditugaskan' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600">{{ reservation.guests }} orang</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <StatusBadge :status="reservation.status" />
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <Link
                                            :href="route('admin.reservations.show', reservation.id)"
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
                        <Pagination :links="reservations.links" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';
import Pagination from '@/Components/Common/Pagination.vue';

const props = defineProps({
    reservations: {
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
const filterDate = ref(props.filters.date || '');

const statusTabs = [
    { value: '', label: 'Semua' },
    { value: 'pending', label: 'Menunggu' },
    { value: 'confirmed', label: 'Dikonfirmasi' },
    { value: 'seated', label: 'Sedang Makan' },
    { value: 'completed', label: 'Selesai' },
    { value: 'cancelled', label: 'Dibatalkan' },
    { value: 'no_show', label: 'Tidak Datang' },
];

const localFilters = ref({
    status: props.filters.status || '',
    search: props.filters.search || '',
    date: props.filters.date || '',
});

const setStatusFilter = (status) => {
    localFilters.value.status = status;
    applyFilters();
};

const applyFilters = () => {
    localFilters.value.date = filterDate.value;
    loading.value = true;
    router.get(
        route('admin.reservations.index'),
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
        date: '',
    };
    filterDate.value = '';
    applyFilters();
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

// Watch for external filter changes
watch(() => props.filters, (newFilters) => {
    localFilters.value = {
        status: newFilters.status || '',
        search: newFilters.search || '',
        date: newFilters.date || '',
    };
    filterDate.value = newFilters.date || '';
}, { deep: true });
</script>