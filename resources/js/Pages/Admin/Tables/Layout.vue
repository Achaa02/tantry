<!-- resources/js/Pages/Admin/Tables/Layout.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Layout Meja" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Layout Meja</h1>
                        <p class="text-sm text-gray-600">Visualisasi semua meja restoran</p>
                    </div>
                    <Link
                        :href="route('admin.tables.index')"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        ← Kembali
                    </Link>
                </div>

                <!-- Legend -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-6">
                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-green-500 rounded-full"></span>
                            <span class="text-sm text-gray-600">Tersedia</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-yellow-500 rounded-full"></span>
                            <span class="text-sm text-gray-600">Reservasi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-red-500 rounded-full"></span>
                            <span class="text-sm text-gray-600">Digunakan</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-gray-300 rounded-full"></span>
                            <span class="text-sm text-gray-600">Tidak Tersedia</span>
                        </div>
                        <div class="flex-1"></div>
                        <div class="flex items-center gap-2">
                            <button
                                @click="refreshLayout"
                                class="text-sm text-primary-600 hover:text-primary-900"
                            >
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Room Layout -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div v-if="loading" class="p-12 text-center">
                        <LoadingSpinner text="Memuat layout..." />
                    </div>

                    <div v-else-if="tables.length === 0" class="p-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            <p class="text-gray-500 font-medium">Belum ada meja</p>
                            <p class="text-sm text-gray-400 mt-1">Tambahkan meja untuk melihat layout</p>
                        </div>
                    </div>

                    <div v-else>
                        <!-- Room Areas -->
                        <div v-for="location in locations" :key="location" class="mb-8 last:mb-0">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ location }}</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                <div
                                    v-for="table in getTablesByLocation(location)"
                                    :key="table.id"
                                    class="relative bg-gray-50 rounded-lg p-4 hover:shadow-md transition-all cursor-pointer"
                                    @click="showTableDetail(table)"
                                >
                                    <!-- Status Dot -->
                                    <div class="absolute top-2 right-2">
                                        <span
                                            class="w-3 h-3 rounded-full inline-block"
                                            :class="{
                                                'bg-green-500': table.status === 'available',
                                                'bg-yellow-500': table.status === 'reserved',
                                                'bg-red-500': table.status === 'occupied',
                                                'bg-gray-300': table.status === 'unavailable',
                                            }"
                                        ></span>
                                    </div>

                                    <!-- Table Icon -->
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-16 h-16 rounded-full flex items-center justify-center text-2xl mb-2"
                                            :class="{
                                                'bg-green-100': table.status === 'available',
                                                'bg-yellow-100': table.status === 'reserved',
                                                'bg-red-100': table.status === 'occupied',
                                                'bg-gray-200': table.status === 'unavailable',
                                            }"
                                        >
                                            🪑
                                        </div>
                                        <p class="text-sm font-bold text-gray-900">{{ table.number }}</p>
                                        <p class="text-xs text-gray-500">{{ table.capacity }} orang</p>
                                    </div>

                                    <!-- Reservation Info -->
                                    <div v-if="table.reservation" class="mt-2 text-center">
                                        <p class="text-xs font-medium text-primary-600">
                                            {{ table.reservation.customer_name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ table.reservation.time }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Legend Footer -->
                        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
                            <p class="text-sm text-gray-500">
                                Klik meja untuk melihat detail reservasi
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Table Detail Modal -->
                <Modal :show="showDetailModal" @close="showDetailModal = false">
                    <div class="p-6">
                        <div v-if="selectedTable" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ selectedTable.number }}
                                </h3>
                                <span
                                    class="text-sm font-medium px-3 py-1 rounded-full"
                                    :class="{
                                        'bg-green-100 text-green-700': selectedTable.status === 'available',
                                        'bg-yellow-100 text-yellow-700': selectedTable.status === 'reserved',
                                        'bg-red-100 text-red-700': selectedTable.status === 'occupied',
                                        'bg-gray-100 text-gray-700': selectedTable.status === 'unavailable',
                                    }"
                                >
                                    {{ getStatusLabel(selectedTable.status) }}
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Kapasitas</p>
                                    <p class="font-medium text-gray-900">{{ selectedTable.capacity }} orang</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Lokasi</p>
                                    <p class="font-medium text-gray-900">{{ selectedTable.location || '-' }}</p>
                                </div>
                            </div>
                            <div v-if="selectedTable.reservation" class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-semibold text-gray-900 mb-2">Reservasi Aktif</h4>
                                <div class="space-y-2">
                                    <div>
                                        <p class="text-sm text-gray-500">Pelanggan</p>
                                        <p class="font-medium text-gray-900">{{ selectedTable.reservation.customer_name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Waktu</p>
                                        <p class="font-medium text-gray-900">{{ selectedTable.reservation.time }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Tamu</p>
                                        <p class="font-medium text-gray-900">{{ selectedTable.reservation.guests }} orang</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button
                                    @click="showDetailModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </Modal>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    tables: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);
const showDetailModal = ref(false);
const selectedTable = ref(null);

const locations = computed(() => {
    const locs = new Set();
    props.tables.forEach(table => {
        if (table.location) {
            locs.add(table.location);
        }
    });
    return Array.from(locs).sort();
});

const getTablesByLocation = (location) => {
    return props.tables
        .filter(table => table.location === location)
        .sort((a, b) => a.number.localeCompare(b.number, undefined, { numeric: true }));
};

const getStatusLabel = (status) => {
    const labels = {
        available: 'Tersedia',
        reserved: 'Reservasi',
        occupied: 'Digunakan',
        unavailable: 'Tidak Tersedia',
    };
    return labels[status] || status;
};

const showTableDetail = (table) => {
    selectedTable.value = table;
    showDetailModal.value = true;
};

const refreshLayout = () => {
    loading.value = true;
    router.reload({
        preserveState: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};
</script>