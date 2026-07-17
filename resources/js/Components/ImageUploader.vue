<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => []
    },
    maxImages: {
        type: Number,
        default: 12
    }
});

const emit = defineEmits(['update:modelValue']);

const dragOver = ref(false);
const fileInput = ref(null);

const images = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
});

const handleDrop = (e) => {
    dragOver.value = false;
    const files = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
    addFiles(files);
};

const handleFileSelect = (e) => {
    const files = Array.from(e.target.files);
    addFiles(files);
    e.target.value = '';
};

const addFiles = (files) => {
    const remaining = props.maxImages - images.value.length;
    const toAdd = files.slice(0, remaining);
    
    toAdd.forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            images.value = [...images.value, {
                id: Date.now() + Math.random(),
                file: file,
                preview: e.target.result,
                name: file.name
            }];
        };
        reader.readAsDataURL(file);
    });
};

const removeImage = (index) => {
    images.value = images.value.filter((_, i) => i !== index);
};

const setAsCover = (index) => {
    if (index === 0) return;
    const newImages = [...images.value];
    const [item] = newImages.splice(index, 1);
    newImages.unshift(item);
    images.value = newImages;
};

const openFilePicker = () => {
    fileInput.value?.click();
};
</script>

<template>
    <div class="space-y-4">
        <!-- Upload Area -->
        <div 
            @dragover.prevent="dragOver = true"
            @dragleave.prevent="dragOver = false"
            @drop.prevent="handleDrop"
            @click="openFilePicker"
            :class="[
                'border-2 border-dashed rounded-lg p-8 text-center cursor-pointer transition-all',
                dragOver ? 'border-teal bg-teal/5' : 'border-gray-300 hover:border-primary hover:bg-gray-50',
                images.length >= maxImages ? 'opacity-50 pointer-events-none' : ''
            ]"
        >
            <input 
                ref="fileInput"
                type="file"
                multiple
                accept="image/*"
                class="hidden"
                @change="handleFileSelect"
            />
            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-primary font-medium mb-1">Click to upload or drag and drop</p>
            <p class="text-sm text-muted">PNG, JPG up to 5MB each (Max {{ maxImages }} images)</p>
        </div>

        <!-- Image Preview Grid -->
        <div v-if="images.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
            <div 
                v-for="(image, index) in images" 
                :key="image.id"
                class="relative group aspect-square rounded-lg overflow-hidden border-2"
                :class="index === 0 ? 'border-teal' : 'border-gray-200'"
            >
                <img :src="image.preview" :alt="image.name" class="w-full h-full object-cover"/>
                
                <!-- Cover Badge -->
                <span v-if="index === 0" class="absolute top-1 left-1 px-2 py-0.5 bg-teal text-primary text-[10px] font-bold rounded">
                    COVER
                </span>

                <!-- Overlay Actions -->
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button 
                        v-if="index !== 0"
                        @click.stop="setAsCover(index)"
                        class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-primary hover:bg-teal transition"
                        title="Set as cover"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </button>
                    <button 
                        @click.stop="removeImage(index)"
                        class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 transition"
                        title="Remove"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Add More Button -->
            <div 
                v-if="images.length < maxImages"
                @click="openFilePicker"
                class="aspect-square rounded-lg border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer hover:border-primary hover:bg-gray-50 transition"
            >
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span class="text-xs text-muted mt-1">Add more</span>
            </div>
        </div>

        <!-- Image Count -->
        <p class="text-sm text-muted text-center">
            {{ images.length }} / {{ maxImages }} images uploaded
        </p>
    </div>
</template>
