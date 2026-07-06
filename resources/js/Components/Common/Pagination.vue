<!-- resources/js/Components/Common/Pagination.vue -->
<template>
    <nav v-if="links && links.length > 3" class="flex items-center gap-1">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                class="px-3 py-1 rounded text-sm transition-colors"
                :class="link.active ? 'bg-primary-600 text-white' : 'text-gray-700 hover:bg-gray-100'"
                v-html="link.label"
            />
            <span
                v-else
                class="px-3 py-1 rounded text-sm text-gray-400"
                v-html="link.label"
            />
        </template>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});
</script>