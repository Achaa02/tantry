<!-- resources/js/Components/Auth/PasswordStrength.vue -->
<template>
    <div v-if="password" class="mt-2">
        <div class="flex items-center gap-2">
            <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                <div
                    class="h-full transition-all duration-300 rounded-full"
                    :class="strengthClass"
                    :style="{ width: strengthPercentage + '%' }"
                ></div>
            </div>
            <span class="text-xs font-medium" :class="strengthTextClass">
                {{ strengthLabel }}
            </span>
        </div>
        <div v-if="strength < 100" class="mt-1 text-xs text-gray-500">
            {{ strengthMessage }}
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    password: {
        type: String,
        default: '',
    },
});

const getPasswordStrength = (password) => {
    let score = 0;
    
    if (password.length === 0) return { score: 0, label: 'Kosong', color: 'gray' };
    
    // Length check
    if (password.length >= 8) score += 25;
    if (password.length >= 12) score += 15;
    
    // Complexity checks
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score += 20;
    if (/\d/.test(password)) score += 20;
    if (/[^a-zA-Z0-9]/.test(password)) score += 20;
    
    // Bonus for length
    if (password.length >= 16) score += 10;
    
    return Math.min(score, 100);
};

const strength = computed(() => getPasswordStrength(props.password));

const strengthLabel = computed(() => {
    if (strength.value === 0) return 'Kosong';
    if (strength.value < 40) return 'Lemah';
    if (strength.value < 60) return 'Sedang';
    if (strength.value < 80) return 'Kuat';
    return 'Sangat Kuat';
});

const strengthClass = computed(() => {
    if (strength.value < 40) return 'bg-red-500';
    if (strength.value < 60) return 'bg-yellow-500';
    if (strength.value < 80) return 'bg-blue-500';
    return 'bg-green-500';
});

const strengthTextClass = computed(() => {
    if (strength.value < 40) return 'text-red-500';
    if (strength.value < 60) return 'text-yellow-500';
    if (strength.value < 80) return 'text-blue-500';
    return 'text-green-500';
});

const strengthPercentage = computed(() => strength.value);

const strengthMessage = computed(() => {
    if (strength.value < 40) {
        return 'Gunakan minimal 8 karakter dengan huruf besar, kecil, angka, dan simbol.';
    }
    if (strength.value < 60) {
        return 'Tambahkan simbol dan angka untuk password yang lebih kuat.';
    }
    if (strength.value < 80) {
        return 'Password cukup kuat. Tambahkan lebih banyak karakter untuk yang lebih baik.';
    }
    return 'Password sangat aman! 👍';
});
</script>