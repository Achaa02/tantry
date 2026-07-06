<!-- resources/js/Pages/Admin/Menus/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Menu" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Menu</h1>
                        <p class="text-sm text-gray-600">Kelola semua menu makanan & minuman</p>
                    </div>
                    <Link
                        :href="route('admin.menus.create')"
                        class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Menu
                    </Link>
                </div>

                <!-- Filters -->
                <SearchFilter
                    :filters="filters"
                    :categories="categories"
                    @filter="applyFilters"
                    @search="applySearch"
                    @reset="resetFilters"
                />

                <!-- Menu Table -->
                <MenuTable
                    :menus="menus"
                    @edit="editMenu"
                    @delete="deleteMenu"
                    @toggle="toggleStatus"
                />

                <!-- Pagination -->
                <div class="mt-4 flex justify-center">
                    <Pagination :links="menus.links" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SearchFilter from '@/Components/Admin/SearchFilter.vue';
import MenuTable from './Components/MenuTable.vue';
import Pagination from '@/Components/Common/Pagination.vue';

const props = defineProps({
    menus: Object,
    categories: Array,
    filters: Object,
});

const applyFilters = (filters) => {
    router.get(route('admin.menus.index'), filters, { preserveState: true });
};

const applySearch = (search) => {
    router.get(route('admin.menus.index'), { ...props.filters, search }, { preserveState: true });
};

const resetFilters = () => {
    router.get(route('admin.menus.index'), {}, { preserveState: true });
};

const editMenu = (menu) => {
    router.get(route('admin.menus.edit', menu.id));
};

const deleteMenu = (menu) => {
    if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
        router.delete(route('admin.menus.destroy', menu.id));
    }
};

const toggleStatus = (menu) => {
    router.post(route('admin.menus.toggle-status', menu.id));
};
</script>