<!-- resources/js/Components/Public/Testimonials.vue -->
<template>
    <section v-if="testimonials && testimonials.length > 0" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">
                Apa Kata Pelanggan?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    v-for="testimonial in testimonials"
                    :key="testimonial.id"
                    class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-1 mb-3">
                        <svg
                            v-for="star in 5"
                            :key="star"
                            class="w-4 h-4"
                            :class="star <= testimonial.rating ? 'text-yellow-400' : 'text-gray-300'"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    
                    <p class="text-gray-600 text-sm italic">
                        "{{ testimonial.comment || testimonial.review_text || 'Makanan sangat enak! Pelayanan cepat dan ramah.' }}"
                    </p>
                    
                    <div class="mt-4 flex items-center gap-3">
                        <img
                            :src="testimonial.customer?.user?.profile_photo_url || '/images/default-avatar.png'"
                            :alt="testimonial.customer?.user?.full_name"
                            class="w-10 h-10 rounded-full object-cover"
                        />
                        <div>
                            <p class="font-medium text-gray-900 text-sm">
                                {{ testimonial.customer?.user?.full_name || 'Pelanggan' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ formatDate(testimonial.created_at) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
defineProps({
    testimonials: {
        type: Array,
        default: () => [],
    },
});

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>