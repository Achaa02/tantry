<!-- resources/js/Pages/Admin/Menus/Edit.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Edit Menu" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Menu</h1>
                        <p class="text-sm text-gray-600">Perbarui informasi menu</p>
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
                        :menu="menu"
                        :categories="categories"
                        @submit="updateMenu"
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
    menu: Object,
    categories: Array,
});

const updateMenu = (data) => {
    router.put(route('admin.menus.update', props.menu.id), data);
};

const cancel = () => {
    router.get(route('admin.menus.index'));
};
</script>