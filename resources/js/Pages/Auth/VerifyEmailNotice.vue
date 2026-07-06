<!-- resources/js/Pages/Auth/VerifyEmailNotice.vue -->
<template>
    <GuestLayout>
        <div class="mb-6 text-center">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Verifikasi Email Anda 📧</h2>
            <p class="text-sm text-gray-600 mt-2">
                Kami telah mengirimkan link verifikasi ke email Anda
            </p>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-700">
                <span class="font-medium">Info:</span>
                Silakan cek email Anda dan klik link verifikasi untuk mengaktifkan akun.
                Jika tidak menemukan email, periksa folder <span class="font-medium">Spam</span>.
            </p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <PrimaryButton
                class="w-full justify-center py-2.5"
                :class="{ 'opacity-75 cursor-not-allowed': form.processing }"
                :disabled="form.processing"
            >
                <span v-if="!form.processing">Kirim Ulang Email Verifikasi</span>
                <span v-else class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim...
                </span>
            </PrimaryButton>
        </form>

        <div class="mt-4 text-center">
            <Link :href="route('logout')" method="post" as="button" class="text-sm text-gray-600 hover:text-gray-900">
                Logout
            </Link>
        </div>

        <!-- Success Message -->
        <div v-if="message" class="mt-4 p-3 rounded-md bg-green-50 border border-green-200">
            <p class="text-sm text-green-600">{{ message }}</p>
        </div>
    </GuestLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    message: String,
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};
</script>