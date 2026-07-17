<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        required: true
    },
    viewAllLink: {
        type: String,
        default: null
    }
});
</script>

<template>
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl md:text-2xl font-bold text-olx-primary">{{ title }}</h2>
        <Link 
            v-if="viewAllLink"
            :href="viewAllLink"
            class="text-olx-cyan hover:underline font-semibold text-sm md:text-base"
        >
            View More
        </Link>
    </div>
</template>
