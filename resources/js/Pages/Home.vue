<script setup>
import { computed } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import HeroBanner from '../Components/HeroBanner.vue';
import CategoryGrid from '../Components/CategoryGrid.vue';
import SectionHeader from '../Components/SectionHeader.vue';
import ListingCard from '../Components/ListingCard.vue';

const props = defineProps({
    freshListings: { type: Array, default: () => [] },
    featuredListings: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

// Check if we have listings to show
const hasListings = computed(() => props.freshListings.length > 0 || props.featuredListings.length > 0);
</script>

<template>
    <AppLayout>
        <HeroBanner />
        <CategoryGrid :categories="categories" />

        <!-- Featured Listings -->
        <section v-if="featuredListings.length > 0" class="max-w-7xl mx-auto px-4 py-8">
            <SectionHeader title="Featured Ads" link="/search?sort=popular" />
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <ListingCard
                    v-for="listing in featuredListings"
                    :key="listing.id"
                    :listing="listing"
                />
            </div>
        </section>

        <!-- Fresh/Latest Listings -->
        <section v-if="freshListings.length > 0" class="max-w-7xl mx-auto px-4 py-8">
            <SectionHeader title="Fresh Recommendations" link="/search?sort=newest" />
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <ListingCard
                    v-for="listing in freshListings"
                    :key="listing.id"
                    :listing="listing"
                />
            </div>
        </section>

        <!-- No Listings Message -->
        <section v-if="!hasListings" class="max-w-7xl mx-auto px-4 py-16 text-center">
            <div class="bg-gray-50 rounded-2xl p-12">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Listings Yet</h3>
                <p class="text-gray-500 mb-6">Be the first to post an ad and start selling!</p>
                <a href="/post-ad" class="inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-full font-semibold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Post Your Ad
                </a>
            </div>
        </section>
    </AppLayout>
</template>
