<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import Breadcrumb from '../Components/Breadcrumb.vue';
import ListingCard from '../Components/ListingCard.vue';

const props = defineProps({
    listing: { type: Object, required: true },
    similarListings: { type: Array, default: () => [] }
});

// Get images from listing
const listingImages = computed(() => {
    if (!props.listing.images || props.listing.images.length === 0) {
        return ['/images/placeholder.jpg'];
    }
    return props.listing.images.map(img => img.webp_url || img.url || `/storage/${img.image_path}`);
});

// Current image for gallery
const currentImageIndex = ref(0);
const currentImage = computed(() => listingImages.value[currentImageIndex.value]);

// Breadcrumbs
const breadcrumbItems = computed(() => {
    const items = [{ label: 'Home', href: '/' }];
    if (props.listing.category) {
        items.push({ 
            label: props.listing.category.name, 
            href: `/category/${props.listing.category.slug}` 
        });
    }
    items.push({ label: props.listing.title.substring(0, 40) + (props.listing.title.length > 40 ? '...' : '') });
    return items;
});

// Location name
const locationName = computed(() => {
    return props.listing.location?.name || '';
});

// Time ago
const timeAgo = computed(() => {
    if (!props.listing.created_at) return '';
    const days = Math.floor((new Date() - new Date(props.listing.created_at)) / (1000 * 60 * 60 * 24));
    if (days === 0) return 'Today';
    if (days === 1) return '1 day ago';
    if (days < 7) return `${days} days ago`;
    if (days < 30) return `${Math.floor(days / 7)} weeks ago`;
    return `${Math.floor(days / 30)} months ago`;
});

const isFavorite = ref(false);

const toggleFavorite = () => {
    isFavorite.value = !isFavorite.value;
};

const formatPrice = (price) => {
    const p = Number(price);
    if (p >= 10000000) return `Rs ${(p / 10000000).toFixed(1)} crore`;
    if (p >= 100000) return `Rs ${(p / 100000).toFixed(1)} lacs`;
    return `Rs ${p.toLocaleString()}`;
};

const shareListing = () => {
    if (navigator.share) {
        navigator.share({
            title: props.listing.title,
            text: `Check out: ${props.listing.title}`,
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href);
        alert('Link copied to clipboard!');
    }
};

const nextImage = () => {
    if (currentImageIndex.value < listingImages.value.length - 1) {
        currentImageIndex.value++;
    }
};

const prevImage = () => {
    if (currentImageIndex.value > 0) {
        currentImageIndex.value--;
    }
};
</script>

<template>
    <AppLayout>
        <div class="bg-light min-h-screen">
            <div class="max-w-7xl mx-auto px-4">
                <!-- Breadcrumb -->
                <Breadcrumb :items="breadcrumbItems" />

                <!-- Main Content -->
                <div class="flex flex-col lg:flex-row gap-6 pb-10">
                    <!-- Left Column - Images & Details -->
                    <main class="flex-1">
                        <!-- Image Gallery -->
                        <div class="bg-white rounded-lg border border-gray-200 p-4 mb-4">
                            <!-- Main Image -->
                            <div class="relative aspect-[4/3] bg-gray-100 rounded-lg overflow-hidden mb-4">
                                <img :src="currentImage" :alt="listing.title" class="w-full h-full object-contain"/>
                                
                                <!-- Navigation Arrows -->
                                <button 
                                    v-if="listingImages.length > 1 && currentImageIndex > 0"
                                    @click="prevImage"
                                    class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow hover:bg-white transition"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                <button 
                                    v-if="listingImages.length > 1 && currentImageIndex < listingImages.length - 1"
                                    @click="nextImage"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow hover:bg-white transition"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>

                                <!-- Image Counter -->
                                <div v-if="listingImages.length > 1" class="absolute bottom-2 right-2 bg-black/60 text-white text-sm px-2 py-1 rounded">
                                    {{ currentImageIndex + 1 }} / {{ listingImages.length }}
                                </div>
                            </div>

                            <!-- Thumbnails -->
                            <div v-if="listingImages.length > 1" class="flex gap-2 overflow-x-auto pb-2">
                                <button 
                                    v-for="(img, index) in listingImages" 
                                    :key="index"
                                    @click="currentImageIndex = index"
                                    :class="['w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden border-2 transition', currentImageIndex === index ? 'border-teal-500' : 'border-transparent opacity-60 hover:opacity-100']"
                                >
                                    <img :src="img" class="w-full h-full object-cover"/>
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Price & Actions -->
                        <div class="lg:hidden bg-white rounded-lg border border-gray-200 p-4 mb-4">
                            <div class="flex items-center justify-between mb-4">
                                <p class="text-2xl font-bold text-primary">{{ formatPrice(listing.price) }}</p>
                                <div class="flex items-center gap-2">
                                    <button 
                                        @click="toggleFavorite"
                                        :class="['w-10 h-10 rounded-full flex items-center justify-center border transition', isFavorite ? 'bg-red-50 border-red-200 text-red-500' : 'border-gray-300 text-muted hover:text-primary']"
                                    >
                                        <svg class="w-5 h-5" :fill="isFavorite ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    </button>
                                    <button 
                                        @click="shareListing"
                                        class="w-10 h-10 rounded-full flex items-center justify-center border border-gray-300 text-muted hover:text-primary transition"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <h1 class="text-lg font-semibold text-primary mb-2">{{ listing.title }}</h1>
                            <div class="flex items-center gap-4 text-sm text-muted">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ locationName }}
                                </span>
                                <span>{{ timeAgo }}</span>
                            </div>
                        </div>

                        <!-- Description Card -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
                            <h2 class="text-lg font-bold text-primary mb-4">Description</h2>
                            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-line">
                                {{ listing.description }}
                            </div>
                        </div>

                        <!-- Details Card -->
                        <div v-if="listing.condition" class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
                            <h2 class="text-lg font-bold text-primary mb-4">Details</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div v-if="listing.condition" class="border-b border-gray-100 pb-3">
                                    <p class="text-xs text-muted mb-1">Condition</p>
                                    <p class="font-medium text-primary capitalize">{{ listing.condition.replace('_', ' ') }}</p>
                                </div>
                                <div v-if="listing.mobile_brand" class="border-b border-gray-100 pb-3">
                                    <p class="text-xs text-muted mb-1">Brand</p>
                                    <p class="font-medium text-primary">{{ listing.mobile_brand.name }}</p>
                                </div>
                                <div v-if="listing.mobile_model" class="border-b border-gray-100 pb-3">
                                    <p class="text-xs text-muted mb-1">Model</p>
                                    <p class="font-medium text-primary">{{ listing.mobile_model.name }}</p>
                                </div>
                                <div v-if="listing.pta_status" class="border-b border-gray-100 pb-3">
                                    <p class="text-xs text-muted mb-1">PTA Status</p>
                                    <p class="font-medium text-primary capitalize">{{ listing.pta_status.replace('_', ' ') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Location Card -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-primary mb-4">Location</h2>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-light flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-primary">{{ locationName }}</p>
                                    <p class="text-sm text-muted">Pakistan</p>
                                </div>
                            </div>
                        </div>
                    </main>

                    <!-- Right Sidebar -->
                    <aside class="w-full lg:w-80 flex-shrink-0 space-y-4">
                        <!-- Price & Actions (desktop) -->
                        <div class="hidden lg:block bg-white rounded-lg border border-gray-200 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-2xl font-bold text-primary">{{ formatPrice(listing.price) }}</p>
                            </div>
                            <h1 class="text-base font-semibold text-primary mb-3">{{ listing.title }}</h1>
                            <div class="flex items-center gap-4 text-sm text-muted mb-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ locationName }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-muted border-t border-gray-200 pt-4">
                                <span>{{ timeAgo }}</span>
                                <span>•</span>
                                <span>{{ listing.views_count || 0 }} views</span>
                            </div>
                            <div class="flex gap-2 mt-4">
                                <button 
                                    @click="toggleFavorite"
                                    :class="['flex-1 py-2 rounded-lg font-medium flex items-center justify-center gap-2 transition', isFavorite ? 'bg-red-50 text-red-500 border border-red-200' : 'border border-gray-300 text-muted hover:text-primary hover:border-primary']"
                                >
                                    <svg class="w-5 h-5" :fill="isFavorite ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    {{ isFavorite ? 'Saved' : 'Save' }}
                                </button>
                                <button 
                                    @click="shareListing"
                                    class="flex-1 py-2 border border-gray-300 rounded-lg font-medium text-muted hover:text-primary hover:border-primary flex items-center justify-center gap-2 transition"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                    Share
                                </button>
                            </div>
                        </div>

                        <!-- Seller Card -->
                        <div v-if="listing.user" class="bg-white rounded-lg border border-gray-200 p-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-12 h-12 rounded-full bg-teal-500 flex items-center justify-center text-white font-bold text-lg">
                                    {{ listing.user.name?.charAt(0)?.toUpperCase() || 'U' }}
                                </div>
                                <div>
                                    <p class="font-semibold text-primary">{{ listing.user.name }}</p>
                                    <p class="text-xs text-muted">Member since {{ new Date(listing.user.created_at).getFullYear() }}</p>
                                </div>
                            </div>
                            <a 
                                v-if="listing.phone"
                                :href="`tel:${listing.phone}`"
                                class="block w-full py-3 bg-teal-500 hover:bg-teal-600 text-white font-semibold rounded-lg text-center transition mb-2"
                            >
                                Call {{ listing.phone }}
                            </a>
                            <button class="w-full py-3 border border-teal-500 text-teal-600 font-semibold rounded-lg hover:bg-teal-50 transition">
                                Chat with Seller
                            </button>
                        </div>

                        <!-- Safety Tips -->
                        <div class="bg-amber-50 rounded-lg border border-amber-200 p-4">
                            <h3 class="font-semibold text-amber-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                Safety Tips
                            </h3>
                            <ul class="text-sm text-amber-700 space-y-2">
                                <li>• Meet seller at a safe public place</li>
                                <li>• Check the item before you buy</li>
                                <li>• Pay only after inspecting the item</li>
                                <li>• Never pay in advance</li>
                            </ul>
                        </div>
                    </aside>
                </div>

                <!-- Similar Ads -->
                <section v-if="similarListings.length > 0" class="pb-10">
                    <h2 class="text-xl font-bold text-primary mb-6">Similar Ads</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <ListingCard
                            v-for="item in similarListings"
                            :key="item.id"
                            :listing="item"
                        />
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
