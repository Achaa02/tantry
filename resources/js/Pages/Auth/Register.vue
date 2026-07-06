<!-- resources/js/Pages/Auth/Register.vue -->
<template>
    <GuestLayout>
        <Head title="Daftar Akun" />

        <div class="mb-6">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center">
                    <span class="text-3xl">🍕</span>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 text-center">Daftar Akun</h2>
            <p class="text-sm text-gray-600 text-center mt-2">
                Bergabung dengan Ropizzumah dan nikmati berbagai promo menarik!
            </p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Full Name -->
            <div>
                <InputLabel for="full_name" value="Nama Lengkap" />
                <TextInput
                    id="full_name"
                    v-model="form.full_name"
                    type="text"
                    class="mt-1 block w-full"
                    placeholder="John Doe"
                    required
                    autofocus
                    autocomplete="name"
                />
                <InputError :message="form.errors.full_name" class="mt-1" />
            </div>

            <!-- Email -->
            <div>
                <InputLabel for="email" value="Alamat Email" />
                <TextInput
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="mt-1 block w-full"
                    placeholder="nama@email.com"
                    required
                    autocomplete="email"
                />
                <InputError :message="form.errors.email" class="mt-1" />
                <p class="mt-1 text-xs text-gray-500">
                    Email akan digunakan untuk login dan notifikasi
                </p>
            </div>

            <!-- Phone -->
            <div>
                <InputLabel for="phone" value="Nomor Telepon" />
                <TextInput
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    class="mt-1 block w-full"
                    placeholder="081234567890"
                    required
                    autocomplete="tel"
                />
                <InputError :message="form.errors.phone" class="mt-1" />
                <p class="mt-1 text-xs text-gray-500">
                    Contoh: 081234567890
                </p>
            </div>

            <!-- Password -->
            <div>
                <InputLabel for="password" value="Password" />
                <div class="relative">
                    <TextInput
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        class="mt-1 block w-full pr-10"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5"
                    >
                        <svg
                            v-if="!showPassword"
                            class="h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg
                            v-else
                            class="h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                <InputError :message="form.errors.password" class="mt-1" />
                
                <!-- Password Strength -->
                <PasswordStrength :password="form.password" />
                
                <p class="mt-1 text-xs text-gray-500">
                    Password minimal 8 karakter dengan kombinasi huruf dan angka
                </p>
            </div>

            <!-- Confirm Password -->
            <div>
                <InputLabel for="password_confirmation" value="Konfirmasi Password" />
                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan password lagi"
                    required
                    autocomplete="new-password"
                />
                <InputError :message="form.errors.password_confirmation" class="mt-1" />
                
                <!-- Password Match Indicator -->
                <div v-if="form.password && form.password_confirmation" class="mt-1">
                    <div class="flex items-center gap-2">
                        <svg
                            v-if="form.password === form.password_confirmation"
                            class="w-4 h-4 text-green-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <svg
                            v-else
                            class="w-4 h-4 text-red-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span
                            class="text-sm"
                            :class="form.password === form.password_confirmation ? 'text-green-600' : 'text-red-600'"
                        >
                            {{ form.password === form.password_confirmation ? 'Password cocok' : 'Password tidak cocok' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div>
                <label class="flex items-start">
                    <input
                        v-model="form.terms"
                        type="checkbox"
                        class="mt-0.5 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                        required
                    />
                    <span class="ml-2 text-sm text-gray-600">
                        Saya setuju dengan
                        <Link :href="route('home')" class="text-primary-600 hover:text-primary-900 underline">
                            Syarat & Ketentuan
                        </Link>
                        dan
                        <Link :href="route('home')" class="text-primary-600 hover:text-primary-900 underline">
                            Kebijakan Privasi
                        </Link>
                    </span>
                </label>
                <InputError :message="form.errors.terms" class="mt-1" />
            </div>

            <!-- Submit Button -->
            <PrimaryButton
                class="w-full justify-center py-2.5"
                :class="{ 'opacity-75 cursor-not-allowed': form.processing }"
                :disabled="form.processing"
            >
                <span v-if="!form.processing">Daftar Sekarang</span>
                <span v-else class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                    </svg>
                    Memproses...
                </span>
            </PrimaryButton>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-600">
                Sudah punya akun?
                <Link :href="route('login')" class="text-primary-600 hover:text-primary-900 font-medium">
                    Masuk sekarang
                </Link>
            </p>
        </form>

        <!-- Social Login (Optional) -->
        <div class="mt-6">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"/>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Atau daftar dengan</span>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.627 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.387.6.113.82-.26.82-.58 0-.287-.01-1.05-.015-2.06-3.338.726-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.73.083-.73 1.205.085 1.838 1.237 1.838 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.762-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.468-2.38 1.235-3.22-.123-.3-.535-1.52.117-3.16 0 0 1.008-.322 3.3 1.23.96-.267 1.98-.4 3-.405 1.02.005 2.04.138 3 .405 2.29-1.552 3.297-1.23 3.297-1.23.653 1.64.24 2.86.118 3.16.768.84 1.233 1.91 1.233 3.22 0 4.61-2.804 5.62-5.476 5.92.43.37.824 1.102.824 2.22 0 1.602-.015 2.894-.015 3.287 0 .322.218.698.825.58 4.765-1.588 8.2-6.085 8.2-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span class="ml-2">GitHub</span>
                </button>
                <button
                    type="button"
                    class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span class="ml-2">Google</span>
                </button>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import PasswordStrength from '@/Components/Auth/PasswordStrength.vue';

const form = useForm({
    full_name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<style scoped>
/* Additional styles if needed */
</style>