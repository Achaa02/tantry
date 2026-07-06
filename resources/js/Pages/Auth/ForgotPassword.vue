<!-- resources/js/Pages/Auth/ForgotPassword.vue -->
<template>
    <GuestLayout>
        <div class="mb-6">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 text-center">Lupa Password? 🔑</h2>
            <p class="text-sm text-gray-600 text-center mt-2">
                Masukkan email Anda dan kami akan mengirimkan link reset password
            </p>
        </div>

        <!-- Status Message -->
        <div v-if="status" class="mb-4 p-3 rounded-md bg-green-50 border border-green-200">
            <p class="text-sm text-green-600">{{ status }}</p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="email" value="Alamat Email" />
                <TextInput
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="mt-1 block w-full"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    autocomplete="email"
                />
                <InputError :message="form.errors.email" class="mt-1" />
            </div>

            <PrimaryButton
                class="w-full justify-center py-2.5"
                :class="{ 'opacity-75 cursor-not-allowed': form.processing }"
                :disabled="form.processing"
            >
                <span v-if="!form.processing">Kirim Link Reset Password</span>
                <span v-else class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim...
                </span>
            </PrimaryButton>

            <p class="text-center text-sm text-gray-600">
                <Link :href="route('login')" class="text-primary-600 hover:text-primary-900 font-medium">
                    ← Kembali ke Login
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>