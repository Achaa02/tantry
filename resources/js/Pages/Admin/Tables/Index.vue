<!-- resources/js/Pages/Admin/Tables/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Meja" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Meja</h1>
                        <p class="text-sm text-gray-600">Kelola semua meja restoran</p>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <Link
                            :href="route('admin.tables.layout')"
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Layout Meja
                        </Link>
                        <Link
                            :href="route('admin.tables.create')"
                            class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Tambah Meja
                        </Link>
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
                                    placeholder="Cari meja..."
                                    @input="applyFilters"
                                />
                            </div>
                        </div>

                        <!-- Availability Filter -->
                        <div>
                            <select
                                v-model="filters.availability"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Status</option>
                                <option value="1">Tersedia</option>
                                <option value="0">Tidak Tersedia</option>
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div>
                            <select
                                v-model="filters.location"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Lokasi</option>
                                <option value="Indoor">Indoor</option>
                                <option value="Outdoor">Outdoor</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>

                        <!-- Capacity Filter -->
                        <div>
                            <select
                                v-model="filters.capacity"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Kapasitas</option>
                                <option value="2">2 orang</option>
                                <option value="4">4 orang</option>
                                <option value="6">6 orang</option>
                                <option value="8">8 orang</option>
                            </select>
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

                <!-- Tables Grid -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div v-if="loading" class="p-12 text-center">
                        <LoadingSpinner text="Memuat meja..." />
                    </div>

                    <div v-else-if="tables.length === 0" class="p-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            <p class="text-gray-500 font-medium">Belum ada meja</p>
                            <p class="text-sm text-gray-400 mt-1">Tambahkan meja baru untuk mulai mengelola restoran</p>
                            <Link
                                :href="route('admin.tables.create')"
                                class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Tambah Meja
                            </Link>
                        </div>
                    </div>

                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 p-4">
                        <div
                            v-for="table in tables"
                            :key="table.id"
                            class="relative bg-gray-50 rounded-lg p-4 hover:shadow-md transition-all"
                        >
                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3">
                                <StatusBadge :status="table.is_available ? 'available' : 'unavailable'" />
                            </div>

                            <!-- Table Number -->
                            <div class="flex items-center gap-3 mb-3">
                                <div
                                    class="w-14 h-14 rounded-full flex items-center justify-center text-2xl font-bold"
                                    :class="table.is_available ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'"
                                >
                                    🪑
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ table.number }}</h3>
                                    <p class="text-sm text-gray-500">{{ table.location || 'Indoor' }}</p>
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="grid grid-cols-2 gap-2 text-sm border-t border-gray-200 pt-3">
                                <div>
                                    <p class="text-gray-500">Kapasitas</p>
                                    <p class="font-medium text-gray-900">{{ table.capacity }} orang</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Status</p>
                                    <p class="font-medium" :class="table.is_available ? 'text-green-600' : 'text-red-600'">
                                        {{ table.is_available ? 'Tersedia' : 'Digunakan' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-3 pt-3 border-t border-gray-200 flex items-center justify-between">
                                <button
                                    @click="toggleStatus(table)"
                                    class="text-sm transition-colors"
                                    :class="table.is_available ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800'"
                                >
                                    {{ table.is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="route('admin.tables.edit', table.id)"
                                        class="p-1.5 rounded hover:bg-gray-200 transition-colors"
                                        title="Edit"
                                    >
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </Link>
                                    <button
                                        @click="deleteTable(table)"
                                        class="p-1.5 rounded hover:bg-gray-200 transition-colors"
                                        title="Hapus"
                                    >
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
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

const props = defineProps({
    tables: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const loading = ref(false);

const localFilters = ref({
    search: props.filters.search || '',
    availability: props.filters.availability || '',
    location: props.filters.location || '',
    capacity: props.filters.capacity || '',
});

const applyFilters = () => {
    loading.value = true;
    router.get(
        route('admin.tables.index'),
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
        search: '',
        availability: '',
        location: '',
        capacity: '',
    };
    applyFilters();
};

const toggleStatus = (table) => {
    if (!confirm(`Apakah Anda yakin ingin ${table.is_available ? 'menonaktifkan' : 'mengaktifkan'} meja ${table.number}?`)) {
        return;
    }
    router.post(route('admin.tables.toggle-availability', table.id), {}, {
        preserveScroll: true,
    });
};

const deleteTable = (table) => {
    if (!confirm(`Apakah Anda yakin ingin menghapus meja ${table.number}?`)) {
        return;
    }
    router.delete(route('admin.tables.destroy', table.id), {
        preserveScroll: true,
    });
};

// Watch for external filter changes
watch(() => props.filters, (newFilters) => {
    localFilters.value = {
        search: newFilters.search || '',
        availability: newFilters.availability || '',
        location: newFilters.location || '',
        capacity: newFilters.capacity || '',
    };
}, { deep: true });
</script>