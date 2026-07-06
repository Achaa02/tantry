<!-- resources/js/Components/Public/ReservationCTA.vue -->
<template>
    <section class="py-12 bg-primary-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Ingin Reservasi Tempat?</h2>
            <p class="text-lg text-white/90 mb-6 max-w-2xl mx-auto">
                Pesan meja sekarang untuk pengalaman makan yang nyaman dan istimewa bersama keluarga atau teman.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <Link
                    :href="route('customer.reservations.create')"
                    class="px-6 py-3 bg-white text-primary-600 rounded-lg font-semibold hover:bg-gray-100 transition-colors"
                >
                    Reservasi Sekarang
                </Link>
                <Link
                    :href="route('public.menu')"
                    class="px-6 py-3 bg-primary-500/30 backdrop-blur-sm border border-white/30 text-white rounded-lg font-semibold hover:bg-primary-500/40 transition-colors"
                >
                    Lihat Menu
                </Link>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>