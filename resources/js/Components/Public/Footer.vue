<!-- resources/js/Components/Public/Footer.vue -->
<template>
    <footer class="bg-gray-900 text-white mt-auto">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="text-2xl">🍕</span>
                        <span class="text-xl font-bold">Ropizzumah</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Rumah makan pizza & pasta terbaik dengan bahan-bahan segar berkualitas.
                    </p>
                    <div class="flex space-x-4 mt-4">
                        <a 
                            href="#" 
                            class="text-gray-400 hover:text-white transition-colors duration-300"
                            aria-label="Facebook"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12z"/>
                            </svg>
                        </a>
                        <a 
                            href="#" 
                            class="text-gray-400 hover:text-white transition-colors duration-300"
                            aria-label="Twitter"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/>
                            </svg>
                        </a>
                        <a 
                            href="#" 
                            class="text-gray-400 hover:text-white transition-colors duration-300"
                            aria-label="Instagram"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <Link 
                                :href="route('home')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Beranda
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('public.menu')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Menu
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('public.about')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Tentang
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('public.contact')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Kontak
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <Link 
                                :href="route('home')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                FAQ
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('home')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Kebijakan Privasi
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('home')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Syarat & Ketentuan
                            </Link>
                        </li>
                        <li>
                            <Link 
                                :href="route('home')" 
                                class="text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                Bantuan
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Hubungi Kami</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Jl. Ropizzumah No. 123, Jakarta</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>info@ropizzumah.com</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>10:00 - 22:00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-800 mt-8 pt-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-400 text-center md:text-left">
                        &copy; {{ new Date().getFullYear() }} Ropizzumah. All rights reserved.
                    </p>
                    <div class="flex items-center gap-4 text-sm text-gray-400">
                        <Link :href="route('home')" class="hover:text-white transition-colors duration-300">
                            Privacy Policy
                        </Link>
                        <span class="text-gray-700">|</span>
                        <Link :href="route('home')" class="hover:text-white transition-colors duration-300">
                            Terms of Service
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
/* Hover effect for social icons */
footer a {
    transition: all 0.3s ease;
}

/* Smooth hover for all links */
footer .hover\\:text-white {
    transition: color 0.3s ease;
}
</style>