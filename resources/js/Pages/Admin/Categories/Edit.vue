<!-- resources/js/Pages/Admin/Categories/Edit.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Edit Kategori" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1>
                        <p class="text-sm text-gray-600">Perbarui informasi kategori</p>
                    </div>
                    <Link
                        :href="route('admin.categories.index')"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        ← Kembali
                    </Link>
                </div>

                <!-- Category Info Card -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center text-4xl">
                            {{ category.icon || '📁' }}
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kategori</p>
                            <p class="text-lg font-semibold text-gray-900">{{ category.name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ category.menus_count || 0 }} menu dalam kategori ini
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Category Name -->
                        <div>
                            <InputLabel for="name" value="Nama Kategori" />
                            <TextInput
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Masukkan nama kategori"
                                required
                                autofocus
                            />
                            <InputError :message="form.errors.name" class="mt-1" />
                        </div>

                        <!-- Icon -->
                        <div>
                            <InputLabel for="icon" value="Ikon" />
                            <div class="flex items-center gap-4">
                                <TextInput
                                    id="icon"
                                    v-model="form.icon"
                                    type="text"
                                    class="mt-1 block w-full"
                                    placeholder="🍕"
                                />
                                <div class="mt-1 w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-3xl">
                                    {{ form.icon || '📁' }}
                                </div>
                            </div>
                            <InputError :message="form.errors.icon" class="mt-1" />
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                                />
                                <span class="ml-2 text-sm text-gray-700">Aktif</span>
                            </label>
                            <p class="mt-1 text-xs text-gray-500">
                                Kategori aktif akan ditampilkan di menu publik
                            </p>
                        </div>

                        <!-- Menu Count Info -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm text-yellow-700">
                                        <span class="font-medium">Info:</span>
                                        Kategori yang memiliki menu tidak dapat dihapus. Nonaktifkan kategori jika ingin menyembunyikannya.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-6 border-t">
                            <Link
                                :href="route('admin.categories.index')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                {{ form.processing ? 'Menyimpan...' : 'Update Kategori' }}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.category.name,
    icon: props.category.icon || '',
    is_active: props.category.is_active,
});

const submit = () => {
    form.put(route('admin.categories.update', props.category.id), {
        preserveScroll: true,
    });
};
</script>