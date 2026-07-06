<!-- resources/js/Layouts/PublicLayout.vue -->
<template>
    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <Navbar />

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <Footer />
    </div>
</template>

<script setup>
import Navbar from '@/Components/Public/Navbar.vue';
import Footer from '@/Components/Public/Footer.vue';
</script>