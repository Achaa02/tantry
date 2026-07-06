<!-- resources/js/Pages/Admin/Categories/Create.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Tambah Kategori" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Tambah Kategori</h1>
                        <p class="text-sm text-gray-600">Tambahkan kategori baru untuk mengelompokkan menu</p>
                    </div>
                    <Link
                        :href="route('admin.categories.index')"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        ← Kembali
                    </Link>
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
                            <p class="mt-1 text-xs text-gray-500">
                                Nama kategori akan digunakan untuk mengelompokkan menu
                            </p>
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
                            <p class="mt-1 text-xs text-gray-500">
                                Masukkan emoji atau ikon untuk kategori (contoh: 🍕, 🍝, 🥤)
                            </p>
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

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-6 border-t">
                            <Link
                                :href="route('admin.categories.index')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Kategori' }}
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

const form = useForm({
    name: '',
    icon: '',
    is_active: true,
});

const submit = () => {
    form.post(route('admin.categories.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>