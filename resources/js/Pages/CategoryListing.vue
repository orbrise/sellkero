<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import Breadcrumb from '../Components/Breadcrumb.vue';
import FilterSidebar from '../Components/FilterSidebar.vue';
import ListingCard from '../Components/ListingCard.vue';

const props = defineProps({
    category: { type: Object, required: true },
    listings: { type: Object, default: () => ({ data: [] }) },
    breadcrumbs: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    filterableFields: { type: Array, default: () => [] },
    fieldSources: { type: Object, default: () => ({}) },
    topLocations: { type: Array, default: () => [] },
});

const breadcrumbItems = computed(() =>
    props.breadcrumbs.map((item, index) => ({
        label: item.name,
        href: index < props.breadcrumbs.length - 1 ? item.href : null
    }))
);

const handleFilterChange = (newFilters) => {
    const params = { ...newFilters };
    // Drop `sort=newest` since it's the default
    if (params.sort === 'newest') delete params.sort;

    router.get(`/category/${props.category.slug}`, params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewMode = ref('grid');

// Get listings data (handle both paginated and array)
const listingsData = computed(() => {
    if (props.listings.data) return props.listings.data;
    if (Array.isArray(props.listings)) return props.listings;
    return [];
});

const totalListings = computed(() => {
    if (props.listings.total) return props.listings.total;
    return listingsData.value.length;
});
</script>

<template>
    <AppLayout>
        <div class="bg-light min-h-screen">
            <div class="max-w-7xl mx-auto px-4">
                <!-- Breadcrumb -->
                <Breadcrumb :items="breadcrumbItems" />
                
                <!-- Category Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-primary">{{ category.name }}</h1>
                        <p class="text-muted text-sm">{{ totalListings.toLocaleString() }} ads</p>
                    </div>
                    
                    <!-- View Toggle -->
                    <div class="hidden md:flex items-center gap-2 bg-white rounded-lg p-1 border border-gray-200">
                        <button 
                            @click="viewMode = 'grid'"
                            :class="['p-2 rounded transition', viewMode === 'grid' ? 'bg-primary text-white' : 'text-muted hover:text-primary']"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button 
                            @click="viewMode = 'list'"
                            :class="['p-2 rounded transition', viewMode === 'list' ? 'bg-primary text-white' : 'text-muted hover:text-primary']"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Subcategories -->
                <div v-if="category.children && category.children.length > 0" class="flex flex-wrap gap-2 mb-6">
                    <a 
                        v-for="child in category.children" 
                        :key="child.id"
                        :href="`/category/${child.slug}`"
                        class="px-3 py-1.5 bg-white border border-gray-200 rounded-full text-sm text-gray-600 hover:border-teal-500 hover:text-teal-600 transition"
                    >
                        {{ child.name }} <span class="text-gray-400">({{ child.listings_count || 0 }})</span>
                    </a>
                </div>

                <!-- Main Content -->
                <div class="flex gap-6 pb-10">
                    <!-- Sidebar -->
                    <aside class="hidden md:block w-72 flex-shrink-0">
                        <FilterSidebar
                            :category="category"
                            :filterable-fields="filterableFields"
                            :field-sources="fieldSources"
                            :top-locations="topLocations"
                            :initial-filters="filters"
                            @filter-change="handleFilterChange"
                        />
                    </aside>

                    <!-- Listings -->
                    <main class="flex-1">
                        <!-- Sort Bar (Mobile) -->
                        <div class="flex md:hidden items-center gap-2 mb-4">
                            <select
                                :value="filters.sort || 'newest'"
                                @change="handleFilterChange({ ...filters, sort: $event.target.value })"
                                class="flex-1 px-3 py-2 border border-gray-200 rounded-lg bg-white text-sm"
                            >
                                <option value="newest">Newest First</option>
                                <option value="price_low">Price: Low to High</option>
                                <option value="price_high">Price: High to Low</option>
                                <option value="popular">Most Popular</option>
                            </select>
                        </div>

                        <!-- Grid View -->
                        <div 
                            v-if="viewMode === 'grid'"
                            class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4"
                        >
                            <ListingCard
                                v-for="listing in listingsData"
                                :key="listing.id"
                                :listing="listing"
                            />
                        </div>

                        <!-- List View -->
                        <div v-else class="space-y-4">
                            <a 
                                v-for="listing in listingsData"
                                :key="listing.id"
                                :href="`/listing/${listing.id}`"
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition flex"
                            >
                                <div class="w-48 h-36 flex-shrink-0 bg-gray-100">
                                    <img 
                                        :src="listing.images && listing.images[0] ? (listing.images[0].thumbnail_url || listing.images[0].webp_url || `/storage/${listing.images[0].image_path}`) : '/images/placeholder.jpg'" 
                                        :alt="listing.title" 
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                                <div class="flex-1 p-4 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-semibold text-primary hover:text-teal-500 transition line-clamp-1">
                                            {{ listing.title }}
                                        </h3>
                                        <p class="text-xl font-bold text-primary mt-1">
                                            Rs {{ Number(listing.price).toLocaleString() }}
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between text-sm text-muted">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ listing.location?.name || '' }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Empty State -->
                        <div v-if="listingsData.length === 0" class="text-center py-16">
                            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-lg font-semibold text-primary mb-2">No ads found</h3>
                            <p class="text-muted mb-6">Try adjusting your filters or be the first to post!</p>
                            <a href="/post-ad" class="inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-full font-semibold transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Post Your Ad
                            </a>
                        </div>

                        <!-- Pagination -->
                        <div v-if="listings.links && listings.links.length > 3" class="flex justify-center mt-8 gap-1">
                            <template v-for="(link, index) in listings.links" :key="index">
                                <a
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="[
                                        'px-4 py-2 border rounded-lg text-sm transition',
                                        link.active 
                                            ? 'bg-teal-500 text-white border-teal-500' 
                                            : 'bg-white text-gray-600 border-gray-200 hover:border-teal-500'
                                    ]"
                                />
                                <span
                                    v-else
                                    v-html="link.label"
                                    class="px-4 py-2 border border-gray-100 rounded-lg text-sm text-gray-400 bg-gray-50"
                                />
                            </template>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
