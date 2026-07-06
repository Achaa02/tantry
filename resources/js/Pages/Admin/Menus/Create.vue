<!-- resources/js/Pages/Admin/Menus/Create.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Tambah Menu" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Tambah Menu</h1>
                        <p class="text-sm text-gray-600">Tambahkan menu baru ke katalog</p>
                    </div>
                    <Link
                        :href="route('admin.menus.index')"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        ← Kembali
                    </Link>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <MenuForm
                        :categories="categories"
                        @submit="storeMenu"
                        @cancel="cancel"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MenuForm from './Components/MenuForm.vue';

defineProps({
    categories: Array,
});

const storeMenu = (data) => {
    router.post(route('admin.menus.store'), data);
};

const cancel = () => {
    router.get(route('admin.menus.index'));
};
</script>