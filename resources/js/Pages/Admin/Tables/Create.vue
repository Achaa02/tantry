<!-- resources/js/Pages/Admin/Tables/Create.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Tambah Meja" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Tambah Meja</h1>
                        <p class="text-sm text-gray-600">Tambahkan meja baru ke restoran</p>
                    </div>
                    <Link
                        :href="route('admin.tables.index')"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        ← Kembali
                    </Link>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Table Number -->
                        <div>
                            <InputLabel for="number" value="Nomor Meja" />
                            <TextInput
                                id="number"
                                v-model="form.number"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Meja 1, Meja A, etc"
                                required
                                autofocus
                            />
                            <InputError :message="form.errors.number" class="mt-1" />
                            <p class="mt-1 text-xs text-gray-500">
                                Masukkan nomor atau kode unik untuk meja
                            </p>
                        </div>

                        <!-- Capacity -->
                        <div>
                            <InputLabel for="capacity" value="Kapasitas" />
                            <select
                                id="capacity"
                                v-model="form.capacity"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                required
                            >
                                <option value="">Pilih Kapasitas</option>
                                <option value="2">2 orang</option>
                                <option value="4">4 orang</option>
                                <option value="6">6 orang</option>
                                <option value="8">8 orang</option>
                                <option value="10">10 orang</option>
                                <option value="12">12 orang</option>
                            </select>
                            <InputError :message="form.errors.capacity" class="mt-1" />
                        </div>

                        <!-- Location -->
                        <div>
                            <InputLabel for="location" value="Lokasi" />
                            <select
                                id="location"
                                v-model="form.location"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                            >
                                <option value="">Pilih Lokasi</option>
                                <option value="Indoor">Indoor</option>
                                <option value="Outdoor">Outdoor</option>
                                <option value="VIP">VIP</option>
                            </select>
                            <InputError :message="form.errors.location" class="mt-1" />
                            <p class="mt-1 text-xs text-gray-500">
                                Lokasi meja di dalam atau luar ruangan
                            </p>
                        </div>

                        <!-- Preview -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Preview Meja</h4>
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-20 h-20 rounded-lg flex items-center justify-center text-3xl"
                                    :class="form.capacity ? 'bg-green-100' : 'bg-gray-200'"
                                >
                                    🪑
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">
                                        {{ form.number || 'Meja Baru' }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Kapasitas: {{ form.capacity || '?' }} orang
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Lokasi: {{ form.location || 'Belum dipilih' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-6 border-t">
                            <Link
                                :href="route('admin.tables.index')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Meja' }}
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
    number: '',
    capacity: '',
    location: '',
});

const submit = () => {
    form.post(route('admin.tables.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>