<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    category: { type: Object, default: () => ({}) },
    filterableFields: { type: Array, default: () => [] },
    fieldSources: { type: Object, default: () => ({}) },
    topLocations: { type: Array, default: () => [] },
    initialFilters: { type: Object, default: () => ({}) },
});

const emit = defineEmits(['filter-change']);

const filters = ref({ ...props.initialFilters });

const priceRanges = [
    { label: 'All Prices', min: '', max: '' },
    { label: 'Under Rs 10,000', min: '', max: '10000' },
    { label: 'Rs 10,000 - 50,000', min: '10000', max: '50000' },
    { label: 'Rs 50,000 - 1 Lac', min: '50000', max: '100000' },
    { label: 'Rs 1 Lac - 5 Lac', min: '100000', max: '500000' },
    { label: 'Rs 5 Lac - 10 Lac', min: '500000', max: '1000000' },
    { label: 'Above Rs 10 Lac', min: '1000000', max: '' },
];

const showFilters = ref(false);

const emitFilters = () => {
    const cleaned = {};
    Object.entries(filters.value).forEach(([k, v]) => {
        if (v === '' || v === null || v === undefined) return;
        if (Array.isArray(v) && v.length === 0) return;
        cleaned[k] = v;
    });
    emit('filter-change', cleaned);
};

const selectPriceRange = (range) => {
    filters.value.min_price = range.min;
    filters.value.max_price = range.max;
    emitFilters();
};

const clearFilters = () => {
    filters.value = { sort: 'newest' };
    emitFilters();
};

// Sync in-flight if parent updates (e.g., after navigation)
watch(() => props.initialFilters, (val) => {
    filters.value = { ...val };
}, { deep: true });

// Return options for a searchable_select field — either flat, grouped, or from source
const getOptionsFor = (field) => {
    if (field.source && props.fieldSources[field.source]) {
        return props.fieldSources[field.source].map((o) => ({ id: o.id, name: o.name }));
    }
    const opts = field.options;
    if (!opts) return [];
    if (Array.isArray(opts)) return opts;
    if (opts.popular || opts.others) {
        return [...(opts.popular || []), ...(opts.others || [])];
    }
    return [];
};

// Model-filtering: if the category has a car_make_id filter and one is selected,
// narrow car_model_id options to that make. Same for mobile_brand/model.
const getFilteredOptionsFor = (field) => {
    const all = getOptionsFor(field);
    if (field.name === 'car_model_id' && filters.value.car_make_id) {
        return all.filter((o) => String(o.car_make_id) === String(filters.value.car_make_id));
    }
    if (field.name === 'mobile_model_id' && filters.value.mobile_brand_id) {
        return all.filter((o) => String(o.mobile_brand_id) === String(filters.value.mobile_brand_id));
    }
    return all;
};

const activeFilterCount = computed(() => {
    const skip = new Set(['sort']);
    return Object.entries(filters.value).filter(([k, v]) => {
        if (skip.has(k)) return false;
        if (v === '' || v === null || v === undefined) return false;
        if (Array.isArray(v) && v.length === 0) return false;
        return true;
    }).length;
});
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <!-- Mobile Toggle -->
        <button
            @click="showFilters = !showFilters"
            class="w-full md:hidden flex items-center justify-between p-4 bg-light"
        >
            <span class="font-semibold text-primary">
                Filters
                <span v-if="activeFilterCount > 0" class="ml-1 px-2 py-0.5 bg-teal text-primary rounded-full text-xs">
                    {{ activeFilterCount }}
                </span>
            </span>
            <svg :class="['w-5 h-5 transition-transform', showFilters ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div :class="['md:block', showFilters ? 'block' : 'hidden']">
            <!-- Location -->
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-primary mb-3">Location</h3>
                <select
                    v-model="filters.location"
                    @change="emitFilters"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent"
                >
                    <option value="">All Pakistan</option>
                    <option v-for="loc in topLocations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
                </select>
            </div>

            <!-- Price -->
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-primary mb-3">Price</h3>
                <div class="space-y-1">
                    <button
                        v-for="range in priceRanges"
                        :key="range.label"
                        @click="selectPriceRange(range)"
                        :class="[
                            'w-full text-left px-3 py-2 text-sm rounded-md transition',
                            ((filters.min_price || '') === range.min && (filters.max_price || '') === range.max)
                                ? 'bg-teal/20 text-primary font-medium'
                                : 'hover:bg-gray-100 text-muted'
                        ]"
                    >
                        {{ range.label }}
                    </button>
                </div>
                <div class="mt-4 space-y-2">
                    <p class="text-xs text-muted">Custom Range</p>
                    <div class="flex gap-2">
                        <input v-model="filters.min_price" type="number" placeholder="Min"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal"/>
                        <input v-model="filters.max_price" type="number" placeholder="Max"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal"/>
                    </div>
                    <button @click="emitFilters"
                        class="w-full py-2 bg-primary text-white text-sm rounded-md hover:bg-primary/90 transition">
                        Apply
                    </button>
                </div>
            </div>

            <!-- Dynamic category-specific filters -->
            <div v-for="field in filterableFields" :key="field.name" class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-primary mb-3">{{ field.label }}</h3>

                <!-- Numeric range (year, kms_driven, etc.) -->
                <div v-if="field.column_type === 'range'" class="flex gap-2">
                    <input
                        v-model="filters[`${field.name}_min`]"
                        @change="emitFilters"
                        type="number"
                        placeholder="Min"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                    />
                    <input
                        v-model="filters[`${field.name}_max`]"
                        @change="emitFilters"
                        type="number"
                        placeholder="Max"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                    />
                </div>

                <!-- Button group -->
                <div v-else-if="field.type === 'button_group'" class="flex flex-wrap gap-2">
                    <button
                        v-for="opt in getOptionsFor(field)"
                        :key="opt.id"
                        type="button"
                        @click="filters[field.name] = filters[field.name] === opt.id ? '' : opt.id; emitFilters()"
                        :class="[
                            'px-3 py-1.5 rounded-full text-sm border-2 transition',
                            filters[field.name] === opt.id
                                ? 'border-teal bg-teal text-primary font-bold ring-2 ring-teal/40'
                                : 'border-gray-200 hover:border-teal/50 text-gray-700'
                        ]"
                    >
                        {{ opt.name }}
                    </button>
                </div>

                <!-- Searchable / regular select -->
                <select
                    v-else-if="field.type === 'searchable_select'"
                    v-model="filters[field.name]"
                    @change="emitFilters"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white"
                >
                    <option value="">{{ field.placeholder || `All ${field.label}` }}</option>
                    <option
                        v-for="opt in getFilteredOptionsFor(field)"
                        :key="opt.id"
                        :value="opt.id"
                    >
                        {{ opt.name }}
                    </option>
                </select>

                <!-- Fallback: plain text -->
                <input
                    v-else
                    v-model="filters[field.name]"
                    @change="emitFilters"
                    type="text"
                    :placeholder="field.placeholder || field.label"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                />
            </div>

            <!-- Sort By -->
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-primary mb-3">Sort By</h3>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" v-model="filters.sort" value="newest" @change="emitFilters" class="text-teal focus:ring-teal"/>
                        <span class="text-sm text-gray-700">Newest First</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" v-model="filters.sort" value="price_low" @change="emitFilters" class="text-teal focus:ring-teal"/>
                        <span class="text-sm text-gray-700">Price: Low to High</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" v-model="filters.sort" value="price_high" @change="emitFilters" class="text-teal focus:ring-teal"/>
                        <span class="text-sm text-gray-700">Price: High to Low</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" v-model="filters.sort" value="popular" @change="emitFilters" class="text-teal focus:ring-teal"/>
                        <span class="text-sm text-gray-700">Most Popular</span>
                    </label>
                </div>
            </div>

            <!-- Clear -->
            <div class="p-4">
                <button
                    @click="clearFilters"
                    class="w-full py-2 border border-gray-300 text-muted text-sm rounded-md hover:bg-gray-50 transition"
                >
                    Clear All Filters
                </button>
            </div>
        </div>
    </div>
</template>
