<script setup>
import { computed } from 'vue';

const props = defineProps({
    password: { type: String, default: '' },
});

const checks = computed(() => ({
    length: props.password.length >= 8,
    lower: /[a-z]/.test(props.password),
    upper: /[A-Z]/.test(props.password),
    number: /\d/.test(props.password),
    symbol: /[^A-Za-z0-9]/.test(props.password),
}));

const score = computed(() => Object.values(checks.value).filter(Boolean).length);

const label = computed(() => {
    if (!props.password) return '';
    if (score.value <= 2) return 'Weak';
    if (score.value === 3) return 'Fair';
    if (score.value === 4) return 'Good';
    return 'Strong';
});

const barColor = computed(() => {
    if (score.value <= 2) return 'bg-red-500';
    if (score.value === 3) return 'bg-yellow-500';
    if (score.value === 4) return 'bg-teal';
    return 'bg-green-500';
});

const labelColor = computed(() => {
    if (score.value <= 2) return 'text-red-600';
    if (score.value === 3) return 'text-yellow-600';
    if (score.value === 4) return 'text-teal';
    return 'text-green-600';
});
</script>

<template>
    <div v-if="password" class="mt-2">
        <div class="flex items-center gap-2 mb-2">
            <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                <div
                    class="h-full transition-all duration-300"
                    :class="barColor"
                    :style="{ width: (score / 5) * 100 + '%' }"
                ></div>
            </div>
            <span class="text-xs font-medium" :class="labelColor">{{ label }}</span>
        </div>
        <ul class="grid grid-cols-2 gap-x-3 gap-y-1 text-xs text-gray-500">
            <li class="flex items-center gap-1" :class="checks.length ? 'text-green-600' : ''">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path v-if="checks.length" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    <circle v-else cx="10" cy="10" r="3"/>
                </svg>
                8+ characters
            </li>
            <li class="flex items-center gap-1" :class="checks.upper ? 'text-green-600' : ''">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path v-if="checks.upper" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    <circle v-else cx="10" cy="10" r="3"/>
                </svg>
                Uppercase
            </li>
            <li class="flex items-center gap-1" :class="checks.lower ? 'text-green-600' : ''">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path v-if="checks.lower" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    <circle v-else cx="10" cy="10" r="3"/>
                </svg>
                Lowercase
            </li>
            <li class="flex items-center gap-1" :class="checks.number ? 'text-green-600' : ''">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path v-if="checks.number" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    <circle v-else cx="10" cy="10" r="3"/>
                </svg>
                Number
            </li>
        </ul>
    </div>
</template>
