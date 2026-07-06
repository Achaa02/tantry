<!-- resources/js/Components/Admin/SearchFilter.vue -->
<template>
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        v-model="searchTerm"
                        type="text"
                        class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                        placeholder="Cari menu..."
                        @input="handleSearch"
                        @keyup.enter="applySearch"
                    />
                </div>
            </div>

            <!-- Category Filter -->
            <div>
                <select
                    v-model="filters.category"
                    class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                    @change="applyFilters"
                >
                    <option value="">Semua Kategori</option>
                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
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
        </div>

        <!-- Sort Options -->
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <span class="text-sm text-gray-600">Urutkan:</span>
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="option in sortOptions"
                    :key="option.value"
                    @click="setSort(option.value)"
                    class="px-3 py-1 text-sm rounded-full transition-colors"
                    :class="filters.sort === option.value ? 'bg-primary-100 text-primary-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                >
                    {{ option.label }}
                </button>
            </div>
        </div>

        <!-- Active Filters -->
        <div v-if="hasActiveFilters" class="mt-4 flex flex-wrap items-center gap-2">
            <span class="text-sm text-gray-600">Filter aktif:</span>
            <span
                v-for="(value, key) in activeFilters"
                :key="key"
                class="inline-flex items-center px-3 py-1 text-sm bg-gray-100 rounded-full"
            >
                {{ key }}: {{ getFilterLabel(key, value) }}
                <button
                    @click="removeFilter(key)"
                    class="ml-2 text-gray-400 hover:text-gray-600"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </span>
            <button
                @click="resetAll"
                class="text-sm text-primary-600 hover:text-primary-900"
            >
                Reset semua
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    filters: {
        type: Object,
        default: () => ({}),
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['filter', 'search', 'reset']);

const searchTerm = ref(props.filters.search || '');
const filters = ref({
    category: props.filters.category || '',
    availability: props.filters.availability !== undefined ? props.filters.availability : '',
    sort: props.filters.sort || 'latest',
});

const sortOptions = [
    { value: 'latest', label: 'Terbaru' },
    { value: 'oldest', label: 'Terlama' },
    { value: 'price_high', label: 'Harga Tertinggi' },
    { value: 'price_low', label: 'Harga Terendah' },
    { value: 'name', label: 'Nama A-Z' },
];

const hasActiveFilters = computed(() => {
    return Object.keys(filters.value).some(key => {
        const val = filters.value[key];
        return val !== '' && val !== null && val !== undefined;
    });
});

const activeFilters = computed(() => {
    const active = {};
    for (const [key, value] of Object.entries(filters.value)) {
        if (value !== '' && value !== null && value !== undefined) {
            active[key] = value;
        }
    }
    return active;
});

const getFilterLabel = (key, value) => {
    const labels = {
        category: props.categories.find(c => c.id == value)?.name || value,
        availability: value == 1 ? 'Tersedia' : 'Tidak Tersedia',
        sort: sortOptions.find(s => s.value === value)?.label || value,
    };
    return labels[key] || value;
};

const handleSearch = () => {
    if (!searchTerm.value) {
        applySearch();
    }
};

const applySearch = () => {
    emit('search', searchTerm.value);
};

const applyFilters = () => {
    emit('filter', filters.value);
};

const setSort = (sort) => {
    filters.value.sort = sort;
    applyFilters();
};

const removeFilter = (key) => {
    filters.value[key] = '';
    applyFilters();
};

const resetAll = () => {
    filters.value = {
        category: '',
        availability: '',
        sort: 'latest',
    };
    searchTerm.value = '';
    emit('reset');
};

// Watch for external filter changes
watch(() => props.filters, (newFilters) => {
    filters.value = {
        category: newFilters.category || '',
        availability: newFilters.availability !== undefined ? newFilters.availability : '',
        sort: newFilters.sort || 'latest',
    };
    searchTerm.value = newFilters.search || '';
}, { deep: true });
</script>