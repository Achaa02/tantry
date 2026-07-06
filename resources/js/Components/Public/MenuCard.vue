<!-- resources/js/Components/Public/MenuCard.vue -->
<template>
    <div class="group bg-white rounded-lg shadow-sm hover:shadow-lg transition-all overflow-hidden">
        <!-- Image -->
        <div class="relative overflow-hidden aspect-[4/3]">
            <img
                :src="menu.image ? `/storage/${menu.image}` : '/images/default-menu.jpg'"
                :alt="menu.name"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
            />
            
            <!-- Badges -->
            <div class="absolute top-2 left-2 flex flex-col gap-1">
                <span
                    v-if="menu.discount_price"
                    class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"
                >
                    Diskon!
                </span>
                <span
                    v-if="menu.is_popular"
                    class="bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full"
                >
                    Populer
                </span>
                <span
                    v-if="menu.is_featured"
                    class="bg-primary-500 text-white text-xs px-2 py-0.5 rounded-full"
                >
                    Unggulan
                </span>
            </div>

            <!-- Quick Action -->
            <button
                @click="quickAdd"
                class="absolute bottom-2 right-2 p-2 bg-primary-600 text-white rounded-full hover:bg-primary-700 transition-colors opacity-0 group-hover:opacity-100"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div class="p-4">
            <div class="flex items-start justify-between">
                <div>
                    <Link :href="route('public.menu.detail', menu.slug)">
                        <h3 class="font-semibold text-gray-900 hover:text-primary-600 transition-colors line-clamp-1">
                            {{ menu.name }}
                        </h3>
                    </Link>
                    <p class="text-sm text-gray-500 mt-0.5">{{ menu.category?.name }}</p>
                </div>
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm text-gray-600">{{ menu.avg_rating || '0' }}</span>
                </div>
            </div>

            <div class="mt-3 flex items-center justify-between">
                <div>
                    <p v-if="menu.discount_price" class="text-sm text-gray-400 line-through">
                        Rp {{ formatPrice(menu.price) }}
                    </p>
                    <p class="text-lg font-bold text-primary-600">
                        Rp {{ formatPrice(menu.discount_price || menu.price) }}
                    </p>
                </div>
                <span class="text-sm text-gray-500">{{ menu.prep_time }} min</span>
            </div>

            <!-- Add to Cart Button -->
            <button
                v-if="auth.user && auth.user.role === 'customer'"
                @click="addToCart"
                class="mt-3 w-full py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm font-medium"
            >
                Tambah ke Keranjang
            </button>
            <Link
                v-else
                :href="route('public.menu.detail', menu.slug)"
                class="mt-3 block w-full text-center py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium"
            >
                Lihat Detail
            </Link>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore.js'; // ✅ IMPORT DENGAN BENAR

const props = defineProps({
    menu: {
        type: Object,
        required: true,
    },
    featured: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const auth = computed(() => page.props.auth);
const cartStore = useCartStore();

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const quickAdd = () => {
    if (auth.value.user?.role === 'customer') {
        addToCart();
    } else {
        router.visit(route('login'));
    }
};

const addToCart = () => {
    cartStore.addItem({
        menu_id: props.menu.id,
        name: props.menu.name,
        price: props.menu.discount_price || props.menu.price,
        image: props.menu.image,
        quantity: 1,
    });
    
    // Show notification
    window.dispatchEvent(new CustomEvent('show-notification', {
        detail: {
            type: 'success',
            message: `${props.menu.name} ditambahkan ke keranjang!`
        }
    }));
};
</script>