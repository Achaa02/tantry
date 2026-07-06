<!-- resources/js/Components/Profile/ProfileHeader.vue -->
<template>
    <div class="relative">
        <!-- Cover Image -->
        <div class="relative h-48 md:h-64 w-full overflow-hidden rounded-t-xl">
            <img
                :src="coverImage"
                alt="Cover"
                class="w-full h-full object-cover"
                loading="lazy"
            />
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
            
            <!-- Edit Cover Button -->
            <button
                v-if="canEdit"
                @click="$emit('editCover')"
                class="absolute bottom-4 right-4 p-2 bg-white/20 backdrop-blur-sm rounded-lg text-white hover:bg-white/30 transition-colors"
                title="Ubah Cover"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
        </div>

        <!-- Profile Info -->
        <div class="relative px-6 -mt-12 md:-mt-16">
            <div class="flex flex-col md:flex-row items-start md:items-end gap-4">
                <!-- Avatar -->
                <div class="relative">
                    <img
                        :src="user.profile_photo_url || '/images/default-avatar.png'"
                        :alt="user.full_name"
                        class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-white shadow-lg object-cover"
                        loading="lazy"
                    />
                    
                    <!-- Online Status -->
                    <span
                        class="absolute bottom-2 right-2 w-4 h-4 border-2 border-white rounded-full"
                        :class="user.is_active ? 'bg-green-400' : 'bg-gray-400'"
                    ></span>
                    
                    <!-- Edit Avatar Button -->
                    <button
                        v-if="canEdit"
                        @click="$emit('editAvatar')"
                        class="absolute bottom-0 right-0 p-1.5 bg-primary-600 rounded-full text-white hover:bg-primary-700 transition-colors shadow-lg"
                        title="Ubah Foto"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                </div>

                <!-- User Details -->
                <div class="flex-1 md:pb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl md:text-3xl font-bold text-white drop-shadow-lg">
                            {{ user.full_name }}
                        </h1>
                        
                        <!-- Role Badge -->
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium backdrop-blur-sm"
                            :class="roleBadgeClass"
                        >
                            {{ user.role_label || user.role }}
                        </span>
                    </div>
                    
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-sm text-white/90">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ user.email }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            {{ user.phone || 'Belum diisi' }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ formatDate(user.created_at) }}
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-2 md:pb-3">
                    <slot name="actions">
                        <Link
                            :href="route('profile.edit')"
                            class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-lg transition-colors text-sm font-medium"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Profil
                        </Link>
                        
                        <Link
                            :href="route('profile.change-password')"
                            class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white rounded-lg transition-colors text-sm font-medium"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Ubah Password
                        </Link>
                    </slot>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    canEdit: {
        type: Boolean,
        default: true,
    },
    coverImage: {
        type: String,
        default: '/images/default-cover.jpg',
    },
});

defineEmits(['editCover', 'editAvatar']);

const roleBadgeClass = computed(() => {
    const classes = {
        admin: 'bg-red-500/80 text-white',
        employee: 'bg-blue-500/80 text-white',
        customer: 'bg-green-500/80 text-white',
    };
    return classes[props.user.role] || 'bg-gray-500/80 text-white';
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>