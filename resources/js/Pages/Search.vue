<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import ListingCard from '../Components/ListingCard.vue';

const props = defineProps({
    listings: { type: Object, default: () => ({ data: [] }) },
    categories: { type: Array, default: () => [] },
    locations: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    selectedCategory: { type: Object, default: null },
    selectedLocation: { type: Object, default: null },
});

const searchQuery = ref(props.filters.q || '');
const selectedCategoryId = ref(props.filters.category || '');
const selectedLocationId = ref(props.filters.location || '');
const minPrice = ref(props.filters.min_price || '');
const maxPrice = ref(props.filters.max_price || '');
const condition = ref(props.filters.condition || '');
const sortBy = ref(props.filters.sort || 'newest');
const showFilters = ref(false);

const applyFilters = () => {
    router.get('/search', {
        q: searchQuery.value || undefined,
        category: selectedCategoryId.value || undefined,
        location: selectedLocationId.value || undefined,
        min_price: minPrice.value || undefined,
        max_price: maxPrice.value || undefined,
        condition: condition.value || undefined,
        sort: sortBy.value !== 'newest' ? sortBy.value : undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    searchQuery.value = '';
    selectedCategoryId.value = '';
    selectedLocationId.value = '';
    minPrice.value = '';
    maxPrice.value = '';
    condition.value = '';
    sortBy.value = 'newest';
    router.get('/search');
};

// Get listings data
const listingsData = computed(() => {
    if (props.listings.data) return props.listings.data;
    if (Array.isArray(props.listings)) return props.listings;
    return [];
});

const totalListings = computed(() => {
    if (props.listings.total) return props.listings.total;
    return listingsData.value.length;
});

const hasActiveFilters = computed(() => {
    return searchQuery.value || selectedCategoryId.value || selectedLocationId.value || 
           minPrice.value || maxPrice.value || condition.value;
});

// Debounced search
let searchTimeout = null;
watch(searchQuery, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(applyFilters, 500);
});
</script>

<template>
    <AppLayout>
        <div class="bg-light min-h-screen">
            <div class="max-w-7xl mx-auto px-4 py-6">
                <!-- Search Header -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                    <div class="flex flex-col md:flex-row gap-4">
                        <!-- Search Input -->
                        <div class="flex-1 relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search for anything..."
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                            />
                        </div>
                        
                        <!-- Category Select -->
                        <select 
                            v-model="selectedCategoryId"
                            @change="applyFilters"
                            class="px-4 py-3 border border-gray-200 rounded-lg bg-white min-w-[180px]"
                        >
                            <option value="">All Categories</option>
                            <template v-for="cat in categories" :key="cat.id">
                                <option :value="cat.id">{{ cat.name }}</option>
                                <option 
                                    v-for="child in cat.children" 
                                    :key="child.id" 
                                    :value="child.id"
                                >
                                    &nbsp;&nbsp;{{ child.name }}
                                </option>
                            </template>
                        </select>
                        
                        <!-- Location Select -->
                        <select 
                            v-model="selectedLocationId"
                            @change="applyFilters"
                            class="px-4 py-3 border border-gray-200 rounded-lg bg-white min-w-[180px]"
                        >
                            <option value="">All Locations</option>
                            <template v-for="loc in locations" :key="loc.id">
                                <option :value="loc.id">{{ loc.name }}</option>
                                <option 
                                    v-for="child in loc.children" 
                                    :key="child.id" 
                                    :value="child.id"
                                >
                                    &nbsp;&nbsp;{{ child.name }}
                                </option>
                            </template>
                        </select>
                        
                        <!-- Filter Toggle -->
                        <button 
                            @click="showFilters = !showFilters"
                            class="px-4 py-3 border border-gray-200 rounded-lg bg-white hover:bg-gray-50 flex items-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            Filters
                        </button>
                    </div>
                    
                    <!-- Expanded Filters -->
                    <div v-if="showFilters" class="mt-4 pt-4 border-t border-gray-100">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <!-- Price Range -->
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Min Price</label>
                                <input 
                                    v-model="minPrice"
                                    type="number"
                                    placeholder="0"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg"
                                    @change="applyFilters"
                                />
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Max Price</label>
                                <input 
                                    v-model="maxPrice"
                                    type="number"
                                    placeholder="Any"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg"
                                    @change="applyFilters"
                                />
                            </div>
                            
                            <!-- Condition -->
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Condition</label>
                                <select 
                                    v-model="condition"
                                    @change="applyFilters"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-white"
                                >
                                    <option value="">Any</option>
                                    <option value="new">New</option>
                                    <option value="used">Used</option>
                                    <option value="refurbished">Refurbished</option>
                                </select>
                            </div>
                            
                            <!-- Sort -->
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Sort By</label>
                                <select 
                                    v-model="sortBy"
                                    @change="applyFilters"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-white"
                                >
                                    <option value="newest">Newest First</option>
                                    <option value="price_low">Price: Low to High</option>
                                    <option value="price_high">Price: High to Low</option>
                                    <option value="popular">Most Popular</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-end">
                            <button 
                                v-if="hasActiveFilters"
                                @click="clearFilters"
                                class="text-sm text-red-500 hover:text-red-600"
                            >
                                Clear all filters
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Results Header -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-xl font-bold text-primary">
                            <template v-if="searchQuery">
                                Results for "{{ searchQuery }}"
                            </template>
                            <template v-else-if="selectedCategory">
                                {{ selectedCategory.name }}
                            </template>
                            <template v-else>
                                All Listings
                            </template>
                        </h1>
                        <p class="text-sm text-muted">{{ totalListings.toLocaleString() }} ads found</p>
                    </div>
                    
                    <!-- Sort (Desktop) -->
                    <div class="hidden md:block">
                        <select 
                            v-model="sortBy"
                            @change="applyFilters"
                            class="px-4 py-2 border border-gray-200 rounded-lg bg-white text-sm"
                        >
                            <option value="newest">Newest First</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                            <option value="popular">Most Popular</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filters Tags -->
                <div v-if="hasActiveFilters" class="flex flex-wrap gap-2 mb-4">
                    <span 
                        v-if="selectedCategory"
                        class="inline-flex items-center gap-1 px-3 py-1 bg-teal-50 text-teal-700 rounded-full text-sm"
                    >
                        {{ selectedCategory.name }}
                        <button @click="selectedCategoryId = ''; applyFilters()" class="hover:text-teal-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </span>
                    <span 
                        v-if="selectedLocation"
                        class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-sm"
                    >
                        {{ selectedLocation.name }}
                        <button @click="selectedLocationId = ''; applyFilters()" class="hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </span>
                    <span 
                        v-if="minPrice || maxPrice"
                        class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm"
                    >
                        Rs {{ minPrice || '0' }} - {{ maxPrice || 'Any' }}
                        <button @click="minPrice = ''; maxPrice = ''; applyFilters()" class="hover:text-gray-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </span>
                </div>

                <!-- Listings Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <ListingCard
                        v-for="listing in listingsData"
                        :key="listing.id"
                        :listing="listing"
                    />
                </div>

                <!-- Empty State -->
                <div v-if="listingsData.length === 0" class="text-center py-16">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-primary mb-2">No results found</h3>
                    <p class="text-muted mb-6">Try adjusting your search or filters</p>
                    <button 
                        @click="clearFilters"
                        class="inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-full font-semibold transition"
                    >
                        Clear Filters
                    </button>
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
            </div>
        </div>
    </AppLayout>
</template>
