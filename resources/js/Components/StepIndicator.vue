<script setup>
defineProps({
    steps: {
        type: Array,
        required: true
    },
    currentStep: {
        type: Number,
        required: true
    }
});
</script>

<template>
    <div class="flex items-center justify-center mb-8">
        <div v-for="(step, index) in steps" :key="index" class="flex items-center">
            <!-- Step Circle -->
            <div class="flex flex-col items-center">
                <div 
                    :class="[
                        'w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all',
                        currentStep > index + 1 ? 'bg-teal text-primary' : 
                        currentStep === index + 1 ? 'bg-primary text-white' : 
                        'bg-gray-200 text-gray-500'
                    ]"
                >
                    <svg v-if="currentStep > index + 1" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span v-else>{{ index + 1 }}</span>
                </div>
                <span 
                    :class="[
                        'mt-2 text-xs font-medium hidden sm:block',
                        currentStep >= index + 1 ? 'text-primary' : 'text-gray-400'
                    ]"
                >
                    {{ step }}
                </span>
            </div>
            
            <!-- Connector Line -->
            <div 
                v-if="index < steps.length - 1"
                :class="[
                    'w-12 sm:w-20 h-1 mx-2 rounded transition-all',
                    currentStep > index + 1 ? 'bg-teal' : 'bg-gray-200'
                ]"
            ></div>
        </div>
    </div>
</template>
