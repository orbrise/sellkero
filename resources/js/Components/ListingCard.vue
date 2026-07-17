<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    listing: { type: Object, default: null },
    // Alternative individual props for flexibility
    id: { type: [Number, String], default: null },
    title: { type: String, default: '' },
    price: { type: Number, default: 0 },
    location: { type: String, default: '' },
    image: { type: String, default: '' },
    isFeatured: { type: Boolean, default: false },
    timeAgo: { type: String, default: '' },
    slug: { type: String, default: '' }
});

// Computed to support both listing object and individual props
const data = computed(() => {
    if (props.listing) {
        // Get image from listing (preferring webp, then thumbnail, then original)
        let image = '/images/placeholder.svg';
        if (props.listing.images && props.listing.images.length > 0) {
            const coverImage = props.listing.images.find(img => img.is_cover) || props.listing.images[0];
            // Check if any URL exists and is not empty
            if (coverImage.thumbnail_url && coverImage.thumbnail_url !== '') {
                image = coverImage.thumbnail_url;
            } else if (coverImage.webp_url && coverImage.webp_url !== '') {
                image = coverImage.webp_url;
            } else if (coverImage.url && coverImage.url !== '') {
                image = coverImage.url;
            } else if (coverImage.image_path && coverImage.image_path !== '') {
                // Check if it's already a full URL
                if (coverImage.image_path.startsWith('http')) {
                    image = coverImage.image_path;
                } else {
                    image = `/storage/${coverImage.image_path}`;
                }
            }
        }
        
        // Get location name
        let locationName = '';
        if (props.listing.location) {
            locationName = props.listing.location.name;
        }
        
        return {
            id: props.listing.id,
            title: props.listing.title,
            price: props.listing.price,
            location: locationName,
            image: image,
            isFeatured: props.listing.is_featured || props.listing.isFeatured || false,
            timeAgo: props.listing.time_ago || props.listing.timeAgo || formatTimeAgo(props.listing.created_at),
            slug: props.listing.slug || props.listing.id
        };
    }
    return {
        id: props.id,
        title: props.title,
        price: props.price,
        location: props.location,
        image: props.image || '/images/placeholder.svg',
        isFeatured: props.isFeatured,
        timeAgo: props.timeAgo,
        slug: props.slug || props.id
    };
});

const isFavorited = ref(false);

const toggleFavorite = (e) => {
    e.preventDefault();
    e.stopPropagation();
    isFavorited.value = !isFavorited.value;
};

const formatPrice = (price) => {
    if (price >= 10000000) return `Rs ${(price / 10000000).toFixed(1)} crore`;
    if (price >= 100000) return `Rs ${(price / 100000).toFixed(1)} lacs`;
    return `Rs ${price.toLocaleString('en-PK')}`;
};

const formatTimeAgo = (date) => {
    if (!date) return '';
    const days = Math.floor((new Date() - new Date(date)) / (1000 * 60 * 60 * 24));
    if (days === 0) return 'Today';
    if (days === 1) return '1 day ago';
    if (days < 7) return `${days} days ago`;
    if (days < 30) return `${Math.floor(days / 7)} weeks ago`;
    return `${Math.floor(days / 30)} months ago`;
};
</script>

<template>
    <Link :href="`/listing/${data.id}`" class="listing-card block group">
        <!-- Image -->
        <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
            <img 
                :src="data.image || '/images/placeholder.svg'" 
                :alt="data.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                @error="$event.target.src = '/images/placeholder.svg'"
                loading="lazy"
            />
            
            <!-- Featured -->
            <span v-if="data.isFeatured" class="badge-featured absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-bold text-primary">
                FEATURED
            </span>
            
            <!-- Favorite -->
            <button @click="toggleFavorite" class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow hover:scale-110 transition">
                <svg class="w-5 h-5" :class="isFavorited ? 'text-red-500 fill-current' : 'text-gray-400'" 
                    :fill="isFavorited ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
        </div>
        
        <!-- Content -->
        <div class="p-3">
            <div class="text-lg md:text-xl font-bold text-primary mb-1">{{ formatPrice(data.price) }}</div>
            <h3 class="text-sm text-gray-700 line-clamp-2 mb-2 leading-snug min-h-[40px]">{{ data.title }}</h3>
            <div class="flex items-center justify-between text-xs text-muted">
                <span class="truncate mr-2 uppercase">{{ data.location }}</span>
                <span class="whitespace-nowrap">{{ data.timeAgo }}</span>
            </div>
        </div>
    </Link>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
