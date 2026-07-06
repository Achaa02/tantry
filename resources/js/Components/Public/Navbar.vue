<!-- resources/js/Components/Public/Navbar.vue -->
<template>
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <Link :href="route('home')" class="flex items-center space-x-2">
                    <span class="text-2xl">🍕</span>
                    <span class="text-xl font-bold text-primary-600">Ropizzumah</span>
                </Link>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <Link
                        :href="route('home')"
                        class="text-gray-700 hover:text-primary-600 font-medium"
                        :class="route().current('home') ? 'text-primary-600' : ''"
                    >
                        Beranda
                    </Link>
                    <Link
                        :href="route('public.menu')"
                        class="text-gray-700 hover:text-primary-600 font-medium"
                        :class="route().current('public.menu') ? 'text-primary-600' : ''"
                    >
                        Menu
                    </Link>
                    <Link
                        :href="route('public.about')"
                        class="text-gray-700 hover:text-primary-600 font-medium"
                        :class="route().current('public.about') ? 'text-primary-600' : ''"
                    >
                        Tentang
                    </Link>
                    <Link
                        :href="route('public.contact')"
                        class="text-gray-700 hover:text-primary-600 font-medium"
                        :class="route().current('public.contact') ? 'text-primary-600' : ''"
                    >
                        Kontak
                    </Link>

                    <!-- Auth Buttons -->
                    <div v-if="!auth.user" class="flex items-center space-x-3">
                        <Link
                            :href="route('login')"
                            class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium"
                        >
                            Login
                        </Link>
                        <Link
                            :href="route('register')"
                            class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                        >
                            Daftar
                        </Link>
                    </div>

                    <!-- User Menu -->
                    <div v-else class="relative">
                        <button
                            @click="showDropdown = !showDropdown"
                            class="flex items-center space-x-2 focus:outline-none"
                        >
                            <img
                                :src="auth.user.profile_photo_url || '/images/default-avatar.png'"
                                :alt="auth.user.full_name"
                                class="w-8 h-8 rounded-full object-cover"
                            >
                            <span class="text-gray-700">{{ auth.user.full_name }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div
                            v-show="showDropdown"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 border"
                        >
                            <Link
                                :href="route('profile.index')"
                                class="block px-4 py-2 text-sm hover:bg-gray-50"
                            >
                                Profil
                            </Link>
                            <Link
                                :href="route('dashboard')"
                                class="block px-4 py-2 text-sm hover:bg-gray-50"
                            >
                                Dashboard
                            </Link>
                            <Link
                                v-if="auth.user.role === 'admin'"
                                :href="route('admin.dashboard')"
                                class="block px-4 py-2 text-sm hover:bg-gray-50"
                            >
                                Admin Panel
                            </Link>
                            <hr class="my-1">
                            <button
                                @click="logout"
                                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50"
                            >
                                Logout
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden p-2 rounded-lg hover:bg-gray-100"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div v-show="mobileMenuOpen" class="md:hidden py-4 border-t">
                <div class="flex flex-col space-y-3">
                    <Link
                        :href="route('home')"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                    >
                        Beranda
                    </Link>
                    <Link
                        :href="route('public.menu')"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                    >
                        Menu
                    </Link>
                    <Link
                        :href="route('public.about')"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                    >
                        Tentang
                    </Link>
                    <Link
                        :href="route('public.contact')"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                    >
                        Kontak
                    </Link>

                    <hr v-if="!auth.user">

                    <div v-if="!auth.user" class="px-4 space-y-2">
                        <Link
                            :href="route('login')"
                            class="block w-full text-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                        >
                            Login
                        </Link>
                        <Link
                            :href="route('register')"
                            class="block w-full text-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700"
                        >
                            Daftar
                        </Link>
                    </div>

                    <div v-else class="px-4 space-y-2">
                        <Link
                            :href="route('profile.index')"
                            class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                        >
                            Profil
                        </Link>
                        <Link
                            :href="route('dashboard')"
                            class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg"
                        >
                            Dashboard
                        </Link>
                        <button
                            @click="logout"
                            class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-50 rounded-lg"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const auth = computed(() => page.props.auth);

const showDropdown = ref(false);
const mobileMenuOpen = ref(false);

const logout = () => {
    router.post(route('logout'));
};
</script>