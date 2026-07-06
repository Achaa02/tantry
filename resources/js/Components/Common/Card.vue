<!-- resources/js/Components/Common/Card.vue -->
<template>
    <div
        class="bg-white rounded-lg shadow-sm overflow-hidden"
        :class="[
            padding ? 'p-6' : '',
            hover ? 'hover:shadow-md transition-shadow duration-200' : '',
            customClass
        ]"
    >
        <div v-if="$slots.header" class="border-b border-gray-200 pb-4 mb-4">
            <slot name="header" />
        </div>

        <div>
            <slot />
        </div>

        <div v-if="$slots.footer" class="border-t border-gray-200 pt-4 mt-4">
            <slot name="footer" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    padding: {
        type: Boolean,
        default: true,
    },
    hover: {
        type: Boolean,
        default: false,
    },
    customClass: {
        type: String,
        default: '',
    },
});
</script>