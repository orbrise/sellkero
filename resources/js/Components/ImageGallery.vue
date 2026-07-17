<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    images: {
        type: Array,
        default: () => []
    }
});

const currentIndex = ref(0);
const showLightbox = ref(false);

const currentImage = computed(() => props.images[currentIndex.value] || '');

const nextImage = () => {
    currentIndex.value = (currentIndex.value + 1) % props.images.length;
};

const prevImage = () => {
    currentIndex.value = (currentIndex.value - 1 + props.images.length) % props.images.length;
};

const selectImage = (index) => {
    currentIndex.value = index;
};

const openLightbox = () => {
    showLightbox.value = true;
    document.body.style.overflow = 'hidden';
};

const closeLightbox = () => {
    showLightbox.value = false;
    document.body.style.overflow = 'auto';
};
</script>

<template>
    <div class="space-y-4">
        <!-- Main Image -->
        <div class="relative bg-gray-100 rounded-lg overflow-hidden aspect-[4/3] cursor-pointer group" @click="openLightbox">
            <img 
                :src="currentImage" 
                :alt="`Image ${currentIndex + 1}`"
                class="w-full h-full object-cover"
            />
            
            <!-- Image Counter -->
            <div class="absolute bottom-4 right-4 bg-black/60 text-white px-3 py-1 rounded-full text-sm">
                {{ currentIndex + 1 }} / {{ images.length }}
            </div>

            <!-- Zoom Icon -->
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                </svg>
            </div>

            <!-- Navigation Arrows -->
            <button 
                v-if="images.length > 1"
                @click.stop="prevImage"
                class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow-lg hover:bg-white transition"
            >
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button 
                v-if="images.length > 1"
                @click.stop="nextImage"
                class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow-lg hover:bg-white transition"
            >
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Thumbnails -->
        <div v-if="images.length > 1" class="flex gap-2 overflow-x-auto pb-2">
            <button 
                v-for="(image, index) in images" 
                :key="index"
                @click="selectImage(index)"
                :class="[
                    'flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition',
                    currentIndex === index ? 'border-teal' : 'border-transparent hover:border-gray-300'
                ]"
            >
                <img :src="image" :alt="`Thumbnail ${index + 1}`" class="w-full h-full object-cover"/>
            </button>
        </div>

        <!-- Lightbox -->
        <Teleport to="body">
            <div 
                v-if="showLightbox" 
                class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center"
                @click="closeLightbox"
            >
                <!-- Close Button -->
                <button 
                    @click="closeLightbox"
                    class="absolute top-4 right-4 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition z-10"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <!-- Image -->
                <img 
                    :src="currentImage" 
                    :alt="`Image ${currentIndex + 1}`"
                    class="max-w-full max-h-[90vh] object-contain"
                    @click.stop
                />

                <!-- Navigation -->
                <button 
                    v-if="images.length > 1"
                    @click.stop="prevImage"
                    class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button 
                    v-if="images.length > 1"
                    @click.stop="nextImage"
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <!-- Thumbnails -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                    <button 
                        v-for="(image, index) in images" 
                        :key="index"
                        @click.stop="selectImage(index)"
                        :class="[
                            'w-16 h-16 rounded overflow-hidden border-2 transition',
                            currentIndex === index ? 'border-teal' : 'border-transparent opacity-50 hover:opacity-100'
                        ]"
                    >
                        <img :src="image" :alt="`Thumbnail ${index + 1}`" class="w-full h-full object-cover"/>
                    </button>
                </div>

                <!-- Counter -->
                <div class="absolute top-4 left-4 text-white text-lg">
                    {{ currentIndex + 1 }} / {{ images.length }}
                </div>
            </div>
        </Teleport>
    </div>
</template>
