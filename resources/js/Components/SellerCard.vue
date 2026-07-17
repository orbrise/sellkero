<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    seller: {
        type: Object,
        required: true
    }
});

const getInitials = (name) => {
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
};
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <!-- Seller Info -->
        <div class="flex items-center gap-3 mb-4">
            <div v-if="seller.avatar" class="w-14 h-14 rounded-full overflow-hidden">
                <img :src="seller.avatar" :alt="seller.name" class="w-full h-full object-cover"/>
            </div>
            <div v-else class="w-14 h-14 rounded-full bg-teal/20 flex items-center justify-center">
                <span class="text-lg font-bold text-primary">{{ getInitials(seller.name) }}</span>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-primary">{{ seller.name }}</h3>
                <p class="text-xs text-muted">Member since {{ seller.memberSince }}</p>
            </div>
        </div>

        <!-- Verified Badge -->
        <div v-if="seller.isVerified" class="flex items-center gap-2 mb-4 px-3 py-2 bg-green-50 rounded-lg">
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm text-green-700 font-medium">Verified Seller</span>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-3 mb-4 text-center">
            <div class="bg-light rounded-lg py-2">
                <p class="text-lg font-bold text-primary">{{ seller.totalAds }}</p>
                <p class="text-xs text-muted">Published Ads</p>
            </div>
            <div class="bg-light rounded-lg py-2">
                <p class="text-lg font-bold text-primary">{{ seller.responseRate }}%</p>
                <p class="text-xs text-muted">Response Rate</p>
            </div>
        </div>

        <!-- Contact Buttons -->
        <div class="space-y-2">
            <a 
                :href="`tel:${seller.phone}`"
                class="w-full flex items-center justify-center gap-2 py-3 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ seller.phone }}
            </a>
            <button class="w-full flex items-center justify-center gap-2 py-3 border-2 border-primary text-primary rounded-lg font-medium hover:bg-primary/5 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Chat with Seller
            </button>
        </div>

        <!-- View Profile -->
        <Link 
            :href="`/user/${seller.id}`"
            class="block text-center text-sm text-teal hover:underline mt-4"
        >
            View all ads by this seller →
        </Link>
    </div>
</template>
