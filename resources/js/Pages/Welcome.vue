<!-- resources/js/Pages/Welcome.vue -->
<template>
    <Head title="Ropizzumah" />
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
            <p class="mt-4 text-gray-600">Redirecting to homepage...</p>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';

onMounted(() => {
    router.visit('/');
});
</script>