<!-- resources/js/Pages/Admin/Tables/Edit.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Edit Meja" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Meja</h1>
                        <p class="text-sm text-gray-600">Perbarui informasi meja</p>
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
                        </div>

                        <!-- Current Status -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">Status Saat Ini</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span
                                            class="w-3 h-3 rounded-full"
                                            :class="table.is_available ? 'bg-green-500' : 'bg-red-500'"
                                        ></span>
                                        <span class="text-sm font-medium">
                                            {{ table.is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                                        </span>
                                    </div>
                                </div>
                                <button
                                    @click="toggleStatus"
                                    type="button"
                                    class="px-4 py-2 text-sm rounded-lg transition-colors"
                                    :class="table.is_available ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200'"
                                >
                                    {{ table.is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </div>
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
                                        {{ form.number || 'Meja' }}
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
                                {{ form.processing ? 'Menyimpan...' : 'Update Meja' }}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    table: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    number: props.table.number,
    capacity: props.table.capacity,
    location: props.table.location || '',
});

const submit = () => {
    form.put(route('admin.tables.update', props.table.id), {
        preserveScroll: true,
    });
};

const toggleStatus = () => {
    if (!confirm(`Apakah Anda yakin ingin ${props.table.is_available ? 'menonaktifkan' : 'mengaktifkan'} meja ${props.table.number}?`)) {
        return;
    }
    router.post(route('admin.tables.toggle-availability', props.table.id), {}, {
        preserveScroll: true,
    });
};
</script>