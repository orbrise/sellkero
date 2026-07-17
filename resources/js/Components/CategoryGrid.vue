<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    categories: { type: Array, default: () => [] }
});

// Default emoji icons for categories
const categoryIcons = {
    'mobiles': '📱',
    'mobile-phones': '📱',
    'vehicles': '🚗',
    'cars': '🚗',
    'motorcycles': '🏍️',
    'property-for-sale': '🏠',
    'property-for-rent': '🏢',
    'electronics': '💻',
    'electronics-home-appliances': '💻',
    'bikes': '🚲',
    'business': '🏭',
    'business-industrial-agriculture': '🏭',
    'services': '🔧',
    'jobs': '💼',
    'animals': '🐾',
    'furniture': '🛋️',
    'furniture-home-decor': '🛋️',
    'fashion': '👗',
    'fashion-beauty': '👗',
    'books': '📚',
    'books-sports-hobbies': '📚',
    'kids': '🧸',
};

const getIcon = (category) => {
    // Try to match by slug
    const slug = category.slug?.toLowerCase() || '';
    for (const [key, icon] of Object.entries(categoryIcons)) {
        if (slug.includes(key)) return icon;
    }
    // Default icon
    return '📦';
};
</script>

<template>
    <section class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-7 gap-4 md:gap-6">
            <Link v-for="category in categories" :key="category.id" :href="`/category/${category.slug}`"
                class="category-item flex flex-col items-center group">
                <div class="category-icon w-20 h-20 md:w-24 md:h-24 rounded-full bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-100 flex items-center justify-center mb-2 transition-all group-hover:shadow-lg group-hover:scale-105 group-hover:border-teal-200">
                    <span class="text-3xl md:text-4xl">{{ getIcon(category) }}</span>
                </div>
                <span class="text-xs md:text-sm text-center text-primary font-medium leading-tight px-1">{{ category.name }}</span>
            </Link>
        </div>
    </section>
</template>
