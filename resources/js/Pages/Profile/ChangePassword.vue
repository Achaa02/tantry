<!-- resources/js/Pages/Profile/ChangePassword.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Ubah Password" />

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
                        <li class="text-gray-700 font-medium">Ubah Password</li>
                    </ol>
                </nav>

                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b bg-gray-50">
                        <h2 class="text-lg font-semibold text-gray-900">Ubah Password</h2>
                        <p class="text-sm text-gray-600">Perbarui password akun Anda</p>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="changePassword" class="p-6">
                        <!-- Security Tips -->
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="ml-2 text-sm text-blue-700">
                                    <p class="font-medium">Tips Keamanan Password:</p>
                                    <ul class="mt-1 space-y-1 list-disc list-inside">
                                        <li>Gunakan minimal 8 karakter</li>
                                        <li>Kombinasikan huruf besar, huruf kecil, angka, dan simbol</li>
                                        <li>Jangan gunakan password yang sama dengan akun lain</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Current Password -->
                        <div class="mb-4">
                            <InputLabel for="current_password" value="Password Saat Ini" />
                            <div class="relative">
                                <TextInput
                                    id="current_password"
                                    v-model="form.current_password"
                                    :type="showCurrentPassword ? 'text' : 'password'"
                                    class="mt-1 block w-full pr-10"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                />
                                <button
                                    type="button"
                                    @click="showCurrentPassword = !showCurrentPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5"
                                >
                                    <svg v-if="!showCurrentPassword" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg v-else class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <InputError :message="form.errors.current_password" class="mt-1" />
                        </div>

                        <!-- New Password -->
                        <div class="mb-4">
                            <InputLabel for="new_password" value="Password Baru" />
                            <div class="relative">
                                <TextInput
                                    id="new_password"
                                    v-model="form.new_password"
                                    :type="showNewPassword ? 'text' : 'password'"
                                    class="mt-1 block w-full pr-10"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    @input="checkPasswordStrength"
                                />
                                <button
                                    type="button"
                                    @click="showNewPassword = !showNewPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5"
                                >
                                    <svg v-if="!showNewPassword" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg v-else class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <InputError :message="form.errors.new_password" class="mt-1" />
                            
                            <!-- Password Strength Indicator -->
                            <PasswordStrength :password="form.new_password" />
                        </div>

                        <!-- Confirm New Password -->
                        <div class="mb-4">
                            <InputLabel for="new_password_confirmation" value="Konfirmasi Password Baru" />
                            <TextInput
                                id="new_password_confirmation"
                                v-model="form.new_password_confirmation"
                                type="password"
                                class="mt-1 block w-full"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <InputError :message="form.errors.new_password_confirmation" class="mt-1" />
                        </div>

                        <!-- Password Match Indicator -->
                        <div v-if="form.new_password && form.new_password_confirmation" class="mb-4">
                            <div class="flex items-center gap-2">
                                <svg
                                    v-if="form.new_password === form.new_password_confirmation"
                                    class="w-5 h-5 text-green-500"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
                                <span
                                    class="text-sm"
                                    :class="form.new_password === form.new_password_confirmation ? 'text-green-600' : 'text-red-600'"
                                >
                                    {{ form.new_password === form.new_password_confirmation ? 'Password cocok' : 'Password tidak cocok' }}
                                </span>
                            </div>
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
                                :disabled="form.processing"
                                class="px-6 py-2"
                            >
                                <span v-if="!form.processing">Ubah Password</span>
                                <span v-else class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Memproses...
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
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import PasswordStrength from '@/Components/Auth/PasswordStrength.vue';

const form = useForm({
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
});

const showCurrentPassword = ref(false);
const showNewPassword = ref(false);

const changePassword = () => {
    form.put(route('profile.change-password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};

const checkPasswordStrength = () => {
    // This will trigger the PasswordStrength component
};
</script>