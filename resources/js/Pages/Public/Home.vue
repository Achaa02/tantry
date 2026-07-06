<!-- resources/js/Pages/Public/Home.vue -->
<template>
    <PublicLayout>
        <Head title="Ropizzumah - Pizza & Pasta Restaurant" />

        <!-- Hero Section -->
        <HeroSection />

        <!-- Categories -->
        <section class="py-12 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">
                    Pilih Kategori
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="route('public.menu', { category: category.slug })"
                        class="group bg-white rounded-lg shadow-sm hover:shadow-md transition-all p-4 text-center"
                    >
                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">
                            {{ category.icon || '🍕' }}
                        </div>
                        <h3 class="text-sm font-medium text-gray-900">{{ category.name }}</h3>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Featured Menus -->
        <section class="py-12">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Menu Unggulan
                    </h2>
                    <Link
                        :href="route('public.menu')"
                        class="text-primary-600 hover:text-primary-900 font-medium"
                    >
                        Lihat Semua →
                    </Link>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <MenuCard
                        v-for="menu in featuredMenus"
                        :key="menu.id"
                        :menu="menu"
                    />
                </div>
            </div>
        </section>

        <!-- Promo Banner -->
        <PromoBanner :promotions="promotions" />

        <!-- Why Choose Us -->
        <section class="py-12 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">
                    Mengapa Memilih Ropizzumah?
                </h2>
                <WhyChooseUs />
            </div>
        </section>

        <!-- Popular Menus -->
        <section class="py-12">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Menu Populer
                    </h2>
                    <Link
                        :href="route('public.menu')"
                        class="text-primary-600 hover:text-primary-900 font-medium"
                    >
                        Lihat Semua →
                    </Link>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <MenuCard
                        v-for="menu in popularMenus"
                        :key="menu.id"
                        :menu="menu"
                        :featured="true"
                    />
                </div>
            </div>
        </section>

        <!-- Statistics -->
        <Statistics :stats="stats" />

        <!-- Testimonials -->
        <Testimonials :testimonials="testimonials" />

        <!-- Reservation CTA -->
        <ReservationCTA />

        <!-- Footer -->
        <Footer />
    </PublicLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import HeroSection from '@/Components/Public/HeroSection.vue';
import MenuCard from '@/Components/Public/MenuCard.vue';
import PromoBanner from '@/Components/Public/PromoBanner.vue';
import WhyChooseUs from '@/Components/Public/WhyChooseUs.vue';
import Statistics from '@/Components/Public/Statistics.vue';
import Testimonials from '@/Components/Public/Testimonials.vue';
import ReservationCTA from '@/Components/Public/ReservationCTA.vue';
import Footer from '@/Components/Public/Footer.vue';

defineProps({
    featuredMenus: Array,
    popularMenus: Array,
    categories: Array,
    testimonials: Array,
    promotions: Array,
    stats: Object,
});
</script>