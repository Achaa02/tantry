<!-- resources/js/Components/Admin/MenuTable.vue -->
<template>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Menu</h3>
                <p class="text-sm text-gray-500">
                    Menampilkan {{ menus.data?.length || 0 }} dari {{ menus.total || 0 }} menu
                </p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Bulk Actions -->
                <div v-if="selectedItems.length > 0" class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">
                        {{ selectedItems.length }} dipilih
                    </span>
                    <button
                        @click="bulkAction('activate')"
                        class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded hover:bg-green-200 transition-colors"
                    >
                        Aktifkan
                    </button>
                    <button
                        @click="bulkAction('deactivate')"
                        class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors"
                    >
                        Nonaktifkan
                    </button>
                    <button
                        @click="bulkAction('delete')"
                        class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors"
                    >
                        Hapus
                    </button>
                    <button
                        @click="clearSelection"
                        class="px-3 py-1 text-sm text-gray-500 hover:text-gray-700 transition-colors"
                    >
                        Batal
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left w-10">
                            <input
                                type="checkbox"
                                :checked="isAllSelected"
                                @change="toggleSelectAll"
                                class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                            />
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button
                                @click="sortBy('name')"
                                class="flex items-center gap-1 hover:text-gray-700"
                            >
                                Menu
                                <span v-if="sortField === 'name'">
                                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button
                                @click="sortBy('category_id')"
                                class="flex items-center gap-1 hover:text-gray-700"
                            >
                                Kategori
                                <span v-if="sortField === 'category_id'">
                                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button
                                @click="sortBy('price')"
                                class="flex items-center gap-1 hover:text-gray-700"
                            >
                                Harga
                                <span v-if="sortField === 'price'">
                                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button
                                @click="sortBy('stock')"
                                class="flex items-center gap-1 hover:text-gray-700"
                            >
                                Stok
                                <span v-if="sortField === 'stock'">
                                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Loading State -->
                    <tr v-if="loading">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <LoadingSpinner text="Memuat data..." />
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-else-if="menus.data?.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-gray-500 font-medium">Belum ada menu</p>
                                <p class="text-sm text-gray-400 mt-1">Tambahkan menu baru untuk mulai mengisi katalog</p>
                                <Link
                                    :href="route('admin.menus.create')"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Tambah Menu
                                </Link>
                            </div>
                        </td>
                    </tr>

                    <!-- Data Rows -->
                    <tr
                        v-for="menu in menus.data"
                        :key="menu.id"
                        class="hover:bg-gray-50 transition-colors"
                        :class="{ 'bg-primary-50': selectedItems.includes(menu.id) }"
                    >
                        <!-- Checkbox -->
                        <td class="px-4 py-4">
                            <input
                                type="checkbox"
                                :checked="selectedItems.includes(menu.id)"
                                @change="toggleSelect(menu.id)"
                                class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                            />
                        </td>

                        <!-- Menu Info -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                    <img
                                        :src="menu.image ? `/storage/${menu.image}` : '/images/default-menu.jpg'"
                                        :alt="menu.name"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    />
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ menu.name }}</p>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <p class="text-xs text-gray-500">{{ menu.variant || 'Regular' }}</p>
                                        <span class="text-xs text-gray-300">|</span>
                                        <span class="text-xs text-gray-500">{{ menu.prep_time }} min</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td class="px-4 py-4">
                            <span class="text-sm text-gray-600">
                                {{ menu.category?.name || '-' }}
                            </span>
                        </td>

                        <!-- Price -->
                        <td class="px-4 py-4">
                            <div>
                                <p v-if="menu.discount_price" class="text-xs text-gray-400 line-through">
                                    Rp {{ formatPrice(menu.price) }}
                                </p>
                                <p class="text-sm font-semibold" :class="menu.discount_price ? 'text-green-600' : 'text-primary-600'">
                                    Rp {{ formatPrice(menu.discount_price || menu.price) }}
                                </p>
                            </div>
                        </td>

                        <!-- Stock -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-sm font-medium"
                                    :class="{
                                        'text-red-600': menu.stock <= 0,
                                        'text-orange-600': menu.stock > 0 && menu.stock <= 5,
                                        'text-green-600': menu.stock > 5,
                                    }"
                                >
                                    {{ menu.stock }}
                                </span>
                                <span
                                    v-if="menu.stock <= 5 && menu.stock > 0"
                                    class="text-xs text-orange-600"
                                >
                                    (Stok Menipis)
                                </span>
                                <span
                                    v-if="menu.stock <= 0"
                                    class="text-xs text-red-600 font-medium"
                                >
                                    (Habis)
                                </span>
                            </div>
                            <!-- Stock Progress Bar -->
                            <div class="w-24 h-1 bg-gray-200 rounded-full mt-1">
                                <div
                                    class="h-full rounded-full transition-all"
                                    :class="{
                                        'bg-red-500': menu.stock <= 0,
                                        'bg-orange-500': menu.stock > 0 && menu.stock <= 5,
                                        'bg-green-500': menu.stock > 5,
                                    }"
                                    :style="{ width: Math.min((menu.stock / 50) * 100, 100) + '%' }"
                                ></div>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2">
                                <StatusBadge :status="menu.is_available ? 'available' : 'unavailable'" />
                                <span
                                    v-if="menu.is_featured"
                                    class="text-xs px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded-full"
                                >
                                    ⭐ Unggulan
                                </span>
                                <span
                                    v-if="menu.is_popular"
                                    class="text-xs px-2 py-0.5 bg-purple-100 text-purple-800 rounded-full"
                                >
                                    🔥 Populer
                                </span>
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <!-- Toggle Status -->
                                <button
                                    @click="$emit('toggle', menu)"
                                    class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                                    :title="menu.is_available ? 'Nonaktifkan' : 'Aktifkan'"
                                >
                                    <svg
                                        v-if="menu.is_available"
                                        class="w-5 h-5 text-green-500"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <svg
                                        v-else
                                        class="w-5 h-5 text-red-500"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>

                                <!-- Edit -->
                                <button
                                    @click="$emit('edit', menu)"
                                    class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                                    title="Edit"
                                >
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>

                                <!-- Delete -->
                                <button
                                    @click="$emit('delete', menu)"
                                    class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                                    title="Hapus"
                                >
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-500">
                Menampilkan {{ menus.from || 0 }} - {{ menus.to || 0 }} dari {{ menus.total || 0 }} menu
            </div>
            <Pagination :links="menus.links" />
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';
import Pagination from '@/Components/Common/Pagination.vue';

const props = defineProps({
    menus: {
        type: Object,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
    sortField: {
        type: String,
        default: 'created_at',
    },
    sortDirection: {
        type: String,
        default: 'desc',
    },
});

const emit = defineEmits(['edit', 'delete', 'toggle', 'sort', 'bulk']);

// Selection state
const selectedItems = ref([]);

const isAllSelected = computed(() => {
    if (!props.menus.data?.length) return false;
    return props.menus.data.every(menu => selectedItems.value.includes(menu.id));
});

const toggleSelect = (id) => {
    const index = selectedItems.value.indexOf(id);
    if (index > -1) {
        selectedItems.value.splice(index, 1);
    } else {
        selectedItems.value.push(id);
    }
};

const toggleSelectAll = () => {
    if (isAllSelected.value) {
        selectedItems.value = [];
    } else {
        selectedItems.value = props.menus.data.map(menu => menu.id);
    }
};

const clearSelection = () => {
    selectedItems.value = [];
};

const bulkAction = (action) => {
    if (selectedItems.value.length === 0) return;

    const confirmMessages = {
        activate: 'Aktifkan semua menu yang dipilih?',
        deactivate: 'Nonaktifkan semua menu yang dipilih?',
        delete: 'Hapus semua menu yang dipilih? Tindakan ini tidak dapat dibatalkan!',
    };

    if (!confirm(confirmMessages[action])) return;

    emit('bulk', {
        action,
        ids: selectedItems.value,
    });

    clearSelection();
};

const sortBy = (field) => {
    const newDirection = props.sortField === field && props.sortDirection === 'asc' ? 'desc' : 'asc';
    emit('sort', field, newDirection);
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};
</script>

<style scoped>
/* Hover effect untuk row */
tr {
    transition: background-color 0.15s ease;
}

/* Checkbox styling */
input[type="checkbox"] {
    cursor: pointer;
    width: 16px;
    height: 16px;
}

/* Scrollable table container */
.overflow-x-auto {
    -webkit-overflow-scrolling: touch;
}
</style>