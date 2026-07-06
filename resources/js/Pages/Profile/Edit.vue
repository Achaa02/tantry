<!-- resources/js/Pages/Profile/Edit.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Edit Profil" />

        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb -->
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li>
                            <Link :href="route('dashboard')" class="text-gray-500 hover:text-gray-700">
                                Dashboard
                            </Link>
                        </li>
                        <li>
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </li>
                        <li>
                            <Link :href="route('profile.index')" class="text-gray-500 hover:text-gray-700">
                                Profil Saya
                            </Link>
                        </li>
                        <li>
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </li>
                        <li class="text-gray-700 font-medium">Edit Profil</li>
                    </ol>
                </nav>

                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b bg-gray-50">
                        <h2 class="text-lg font-semibold text-gray-900">Edit Profil</h2>
                        <p class="text-sm text-gray-600">Perbarui informasi akun Anda</p>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="updateProfile" class="p-6">
                        <!-- Profile Photo -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Profil
                            </label>
                            <div class="flex items-center space-x-6">
                                <div class="relative">
                                    <img
                                        :src="previewImage || user.profile_photo_url"
                                        :alt="user.full_name"
                                        class="w-24 h-24 rounded-full object-cover border-2 border-gray-200"
                                    />
                                    <div
                                        v-if="uploading"
                                        class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center"
                                    >
                                        <svg class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div>
                                    <input
                                        ref="photoInput"
                                        type="file"
                                        accept="image/*"
                                        class="hidden"
                                        @change="handlePhotoUpload"
                                    />
                                    <button
                                        type="button"
                                        @click="$refs.photoInput.click()"
                                        class="px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700 transition-colors"
                                    >
                                        Pilih Foto
                                    </button>
                                    <p class="mt-1 text-xs text-gray-500">
                                        JPG, PNG, WEBP. Maks 2MB
                                    </p>
                                </div>
                            </div>
                            <InputError :message="form.errors.profile_image" class="mt-2" />
                        </div>

                        <!-- Full Name -->
                        <div class="mb-4">
                            <InputLabel for="full_name" value="Nama Lengkap" />
                            <TextInput
                                id="full_name"
                                v-model="form.full_name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="form.errors.full_name" class="mt-1" />
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <InputLabel for="email" value="Alamat Email" />
                            <TextInput
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="form.errors.email" class="mt-1" />
                            <p class="mt-1 text-xs text-gray-500">
                                Email digunakan untuk login dan notifikasi
                            </p>
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <InputLabel for="phone" value="Nomor Telepon" />
                            <TextInput
                                id="phone"
                                v-model="form.phone"
                                type="tel"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="form.errors.phone" class="mt-1" />
                        </div>

                        <!-- Submit & Cancel -->
                        <div class="mt-6 flex items-center justify-end gap-3">
                            <Link
                                :href="route('profile.index')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <PrimaryButton
                                :disabled="form.processing || uploading"
                                class="px-6 py-2"
                            >
                                <span v-if="!form.processing && !uploading">Simpan Perubahan</span>
                                <span v-else class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ uploading ? 'Uploading...' : 'Menyimpan...' }}
                                </span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const page = usePage();
const user = page.props.auth.user;

const form = useForm({
    full_name: user.full_name,
    email: user.email,
    phone: user.phone,
    profile_image: null,
});

const previewImage = ref(null);
const uploading = ref(false);

const handlePhotoUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Preview
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.value = e.target.result;
        };
        reader.readAsDataURL(file);

        // Set to form
        form.profile_image = file;
    }
};

const updateProfile = () => {
    if (form.profile_image && typeof form.profile_image === 'object') {
        uploading.value = true;
    }

    form.put(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            previewImage.value = null;
            uploading.value = false;
        },
        onError: () => {
            uploading.value = false;
        },
    });
};
</script>