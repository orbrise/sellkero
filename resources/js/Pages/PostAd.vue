<script setup>
import { ref, computed, watch, reactive, onMounted } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import axios from 'axios';

const props = defineProps({
    categories: Array,
    locations: Array,
});

const page = usePage();

// Steps
const steps = ['Category', 'Details', 'Images', 'Review'];
const currentStep = ref(1);

// Form state
const form = useForm({
    category_id: null,
    title: '',
    description: '',
    price: '',
    location_id: null,
    phone: page.props.auth?.user?.phone || '',
});

// Dynamic fields from category
const categoryFields = ref([]);
const dynamicValues = reactive({});
const dynamicSelections = reactive({});
const loadingFields = ref(false);

// Mobile models (special case - dependent dropdown)
const mobileModels = ref([]);
const loadingModels = ref(false);

// Category selection
const selectedCategory = ref(null);
const selectedSubcategory = ref(null);
const selectedSubSubcategory = ref(null);

// Location selection
const selectedLocation = ref(null);
const selectedArea = ref(null);

// Dropdown states
const openDropdown = ref(null);
const dropdownSearches = reactive({});

// Images
const imageFiles = ref([]);
const imagePreviews = ref([]);

// Location dropdowns
const showLocationDropdown = ref(false);
const showAreaDropdown = ref(false);
const locationSearch = ref('');
const areaSearch = ref('');

// Validation errors
const errors = ref({});

// Computed
const finalCategoryId = computed(() => {
    return selectedSubSubcategory.value?.id || selectedSubcategory.value?.id || selectedCategory.value?.id;
});

const filteredLocations = computed(() => {
    if (!locationSearch.value) return props.locations;
    return props.locations.filter(l => 
        l.name.toLowerCase().includes(locationSearch.value.toLowerCase())
    );
});

const filteredAreas = computed(() => {
    if (!selectedLocation.value?.children) return [];
    if (!areaSearch.value) return selectedLocation.value.children;
    return selectedLocation.value.children.filter(a => 
        a.name.toLowerCase().includes(areaSearch.value.toLowerCase())
    );
});

// Get filtered options for a dropdown
const getFilteredOptions = (field) => {
    const search = (dropdownSearches[field.name] || '').toLowerCase();
    let options = field.options || [];
    
    // Check if options are grouped (has popular/others structure)
    if (options.popular || options.others) {
        const popular = options.popular || [];
        const others = options.others || [];
        const allOptions = [...popular, ...others];
        if (!search) return allOptions;
        return allOptions.filter(opt => opt.name.toLowerCase().includes(search));
    }
    
    // Flat options
    if (!search) return options;
    return options.filter(opt => opt.name.toLowerCase().includes(search));
};

// Check if options are grouped
const isGroupedOptions = (field) => {
    const options = field.options || {};
    return options.popular || options.others;
};

// Get popular options
const getPopularOptions = (field) => {
    const search = (dropdownSearches[field.name] || '').toLowerCase();
    const popular = field.options?.popular || [];
    if (!search) return popular;
    return popular.filter(opt => opt.name.toLowerCase().includes(search));
};

// Get other options
const getOtherOptions = (field) => {
    const search = (dropdownSearches[field.name] || '').toLowerCase();
    const others = field.options?.others || [];
    if (!search) return others;
    return others.filter(opt => opt.name.toLowerCase().includes(search));
};

// Get selected option name
const getSelectedName = (field) => {
    const value = dynamicValues[field.name];
    if (!value) return null;
    
    // Check for grouped options
    if (field.options?.popular || field.options?.others) {
        const allOpts = [...(field.options.popular || []), ...(field.options.others || [])];
        const opt = allOpts.find(o => o.id === value);
        return opt?.name || null;
    }
    
    const opt = (field.options || []).find(o => o.id === value);
    return opt?.name || null;
};

// Features modal state
const showFeaturesModal = ref(false);
const selectedFeatures = ref([]);
const currentFeaturesField = ref(null);

const openFeaturesModal = (field) => {
    currentFeaturesField.value = field;
    selectedFeatures.value = dynamicValues[field.name] ? [...dynamicValues[field.name]] : [];
    showFeaturesModal.value = true;
};

const toggleFeature = (featureId) => {
    const index = selectedFeatures.value.indexOf(featureId);
    if (index > -1) {
        selectedFeatures.value.splice(index, 1);
    } else {
        selectedFeatures.value.push(featureId);
    }
};

const confirmFeatures = () => {
    if (currentFeaturesField.value) {
        dynamicValues[currentFeaturesField.value.name] = [...selectedFeatures.value];
    }
    showFeaturesModal.value = false;
};

const selectAllFeatures = () => {
    if (!currentFeaturesField.value) return;
    const allIds = [];
    (currentFeaturesField.value.options || []).forEach(group => {
        (group.items || []).forEach(item => {
            allIds.push(item.id);
        });
    });
    selectedFeatures.value = allIds;
};

const clearAllFeatures = () => {
    selectedFeatures.value = [];
};

const getSelectedFeaturesCount = (field) => {
    return dynamicValues[field.name]?.length || 0;
};

const getSelectedFeaturesPreview = (field) => {
    const selected = dynamicValues[field.name] || [];
    if (selected.length === 0) return '';
    
    const allItems = [];
    (field.options || []).forEach(group => {
        (group.items || []).forEach(item => {
            if (selected.includes(item.id)) {
                allItems.push(item.name);
            }
        });
    });
    
    if (allItems.length <= 3) return allItems.join(', ');
    return allItems.slice(0, 3).join(', ') + ` +${allItems.length - 3} more`;
};

// Watch category selection to load fields
watch(finalCategoryId, async (newVal) => {
    if (newVal) {
        loadingFields.value = true;
        try {
            const response = await axios.get(`/api/category/${newVal}/fields`);
            categoryFields.value = response.data.fields || [];
            
            // Reset dynamic values
            Object.keys(dynamicValues).forEach(key => delete dynamicValues[key]);
            Object.keys(dynamicSelections).forEach(key => delete dynamicSelections[key]);
            
        } catch (error) {
            console.error('Error loading category fields:', error);
            categoryFields.value = [];
        }
        loadingFields.value = false;
    }
});

// Watch for brand changes to load models
watch(() => dynamicValues.mobile_brand_id, async (newVal) => {
    if (newVal) {
        loadingModels.value = true;
        mobileModels.value = [];
        dynamicValues.mobile_model_id = null;
        dynamicSelections.mobile_model_id = null;
        
        try {
            const response = await axios.get(`/api/mobile-brands/${newVal}/models`);
            mobileModels.value = response.data.models;
            
            // Update the models field options
            const modelField = categoryFields.value.find(f => f.name === 'mobile_model_id');
            if (modelField) {
                modelField.options = response.data.models;
            }
        } catch (error) {
            console.error('Error loading models:', error);
        }
        loadingModels.value = false;
    }
});

// Watch for car make changes to load car models
const carModels = ref([]);
const loadingCarModels = ref(false);

watch(() => dynamicValues.car_make_id, async (newVal) => {
    if (newVal) {
        loadingCarModels.value = true;
        carModels.value = [];
        dynamicValues.car_model_id = null;
        dynamicSelections.car_model_id = null;
        
        try {
            const response = await axios.get(`/api/car-makes/${newVal}/models`);
            carModels.value = response.data.models;
            
            // Update the models field options
            const modelField = categoryFields.value.find(f => f.name === 'car_model_id');
            if (modelField) {
                modelField.options = response.data.models;
            }
        } catch (error) {
            console.error('Error loading car models:', error);
        }
        loadingCarModels.value = false;
    }
});

// Methods
const selectCategory = (category) => {
    selectedCategory.value = category;
    selectedSubcategory.value = null;
    selectedSubSubcategory.value = null;
    categoryFields.value = [];
    resetDynamicFields();
};

const selectSubcategory = (subcategory) => {
    selectedSubcategory.value = subcategory;
    selectedSubSubcategory.value = null;
    categoryFields.value = [];
    resetDynamicFields();
};

const selectSubSubcategory = (subSub) => {
    selectedSubSubcategory.value = subSub;
    resetDynamicFields();
};

const resetDynamicFields = () => {
    Object.keys(dynamicValues).forEach(key => delete dynamicValues[key]);
    Object.keys(dynamicSelections).forEach(key => delete dynamicSelections[key]);
};

const selectFieldOption = (field, option) => {
    dynamicValues[field.name] = option.id;
    dynamicSelections[field.name] = option;
    openDropdown.value = null;
    dropdownSearches[field.name] = '';
};

const toggleButtonOption = (field, option) => {
    if (dynamicValues[field.name] === option.id) {
        dynamicValues[field.name] = null;
        dynamicSelections[field.name] = null;
    } else {
        dynamicValues[field.name] = option.id;
        dynamicSelections[field.name] = option;
    }
};

const selectLocation = (location) => {
    selectedLocation.value = location;
    form.location_id = location.id;
    selectedArea.value = null;
    showLocationDropdown.value = false;
    locationSearch.value = '';
};

const selectArea = (area) => {
    selectedArea.value = area;
    form.location_id = area.id;
    showAreaDropdown.value = false;
    areaSearch.value = '';
};

// Image handling
const handleImageUpload = (event) => {
    const files = Array.from(event.target.files);
    const maxImages = 12;
    const remainingSlots = maxImages - imagePreviews.value.length;
    
    if (remainingSlots <= 0) {
        alert('Maximum 12 images allowed');
        return;
    }
    
    const filesToAdd = files.slice(0, remainingSlots);
    
    filesToAdd.forEach(file => {
        if (file.type.startsWith('image/')) {
            imageFiles.value.push(file);
            
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreviews.value.push({
                    file: file,
                    preview: e.target.result,
                    name: file.name
                });
            };
            reader.readAsDataURL(file);
        }
    });
};

const removeImage = (index) => {
    imagePreviews.value.splice(index, 1);
    imageFiles.value.splice(index, 1);
};

const moveImage = (fromIndex, toIndex) => {
    if (toIndex < 0 || toIndex >= imagePreviews.value.length) return;
    
    const preview = imagePreviews.value.splice(fromIndex, 1)[0];
    imagePreviews.value.splice(toIndex, 0, preview);
    
    const file = imageFiles.value.splice(fromIndex, 1)[0];
    imageFiles.value.splice(toIndex, 0, file);
};

// Validation
const validateStep = (step) => {
    errors.value = {};
    
    if (step === 1) {
        if (!finalCategoryId.value) {
            errors.value.category = 'Please select a category';
            return false;
        }
        // Check if subcategory has further children
        if (selectedSubcategory.value?.children?.length && !selectedSubSubcategory.value) {
            errors.value.category = 'Please select a subcategory';
            return false;
        }
    }
    
    if (step === 2) {
        // Validate required dynamic fields
        categoryFields.value.forEach(field => {
            if (field.required && !dynamicValues[field.name]) {
                errors.value[field.name] = `Please select ${field.label.toLowerCase()}`;
            }
        });
        
        if (!form.title || form.title.length < 10) {
            errors.value.title = 'Title must be at least 10 characters';
        }
        if (form.title.length > 70) {
            errors.value.title = 'Title must be less than 70 characters';
        }
        if (!form.description || form.description.length < 20) {
            errors.value.description = 'Description must be at least 20 characters';
        }
        if (!form.location_id) {
            errors.value.location = 'Please select a location';
        }
        if (!form.price || form.price < 1) {
            errors.value.price = 'Please enter a valid price';
        }
        
        return Object.keys(errors.value).length === 0;
    }
    
    if (step === 3) {
        if (imagePreviews.value.length === 0) {
            errors.value.images = 'Please upload at least one image';
            return false;
        }
    }
    
    return true;
};

const nextStep = () => {
    if (validateStep(currentStep.value)) {
        currentStep.value++;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

const prevStep = () => {
    currentStep.value--;
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const formatPrice = (price) => {
    if (!price) return '0';
    return Number(price).toLocaleString('en-PK');
};

const submitAd = () => {
    if (!validateStep(currentStep.value)) return;
    
    const formDataObj = new FormData();
    
    formDataObj.append('title', form.title);
    formDataObj.append('description', form.description);
    formDataObj.append('price', form.price);
    formDataObj.append('category_id', finalCategoryId.value);
    formDataObj.append('location_id', form.location_id);
    formDataObj.append('phone', form.phone);
    
    // Add all dynamic field values
    Object.keys(dynamicValues).forEach(key => {
        if (dynamicValues[key]) {
            formDataObj.append(key, dynamicValues[key]);
        }
    });
    
    // Add images
    imageFiles.value.forEach((file, index) => {
        formDataObj.append(`images[${index}]`, file);
    });
    
    router.post('/post-ad', formDataObj, {
        forceFormData: true,
        onError: (errs) => {
            console.error('Submission errors:', errs);
        }
    });
};

const closeDropdowns = (e) => {
    if (!e.target.closest('.dropdown-container')) {
        openDropdown.value = null;
        showLocationDropdown.value = false;
        showAreaDropdown.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', closeDropdowns);
});
</script>

<template>
    <Head title="Post Your Ad - SellKero" />
    <AppLayout>
        <div class="bg-gray-50 min-h-screen py-6">
            <div class="max-w-3xl mx-auto px-4">
                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-primary">POST YOUR AD</h1>
                </div>

                <!-- Steps -->
                <div class="flex items-center justify-center mb-8">
                    <div v-for="(step, index) in steps" :key="step" class="flex items-center">
                        <div class="flex flex-col items-center">
                            <div 
                                :class="[
                                    'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-colors',
                                    currentStep > index + 1 ? 'bg-teal text-primary' :
                                    currentStep === index + 1 ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500'
                                ]"
                            >
                                <svg v-if="currentStep > index + 1" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span v-else>{{ index + 1 }}</span>
                            </div>
                            <span class="text-xs mt-1 text-gray-600 hidden sm:block">{{ step }}</span>
                        </div>
                        <div v-if="index < steps.length - 1" 
                            :class="['w-12 sm:w-20 h-0.5 mx-2', currentStep > index + 1 ? 'bg-teal' : 'bg-gray-200']"
                        ></div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    
                    <!-- Step 1: Category Selection -->
                    <div v-if="currentStep === 1" class="p-6">
                        <h2 class="text-lg font-bold text-primary mb-1">Choose a category</h2>
                        <p class="text-sm text-gray-500 mb-6">Select the category that best fits your item</p>
                        
                        <p v-if="errors.category" class="text-red-500 text-sm mb-4">{{ errors.category }}</p>
                        
                        <!-- Main Categories -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            <button
                                v-for="category in categories"
                                :key="category.id"
                                @click="selectCategory(category)"
                                :class="[
                                    'relative p-4 rounded-lg border-2 text-left transition-all hover:shadow-md group',
                                    selectedCategory?.id === category.id
                                        ? 'border-teal bg-teal/10 shadow-md ring-2 ring-teal/40'
                                        : 'border-gray-200 hover:border-primary/30'
                                ]"
                            >
                                <span
                                    v-if="selectedCategory?.id === category.id"
                                    class="absolute top-2 right-2 w-5 h-5 bg-teal rounded-full flex items-center justify-center"
                                >
                                    <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <span class="text-2xl block mb-2">{{ category.icon }}</span>
                                <span
                                    :class="[
                                        'text-sm block',
                                        selectedCategory?.id === category.id ? 'font-bold text-primary' : 'font-medium text-primary'
                                    ]"
                                >{{ category.name }}</span>
                            </button>
                        </div>

                        <!-- Selection breadcrumb (shows current path) -->
                        <div
                            v-if="selectedCategory"
                            class="mt-6 flex items-center gap-2 flex-wrap p-3 bg-teal/5 border border-teal/30 rounded-lg text-sm"
                        >
                            <span class="text-gray-500 font-medium">Selected:</span>
                            <span class="px-2.5 py-1 bg-white border border-teal/40 rounded-full text-primary font-semibold">
                                {{ selectedCategory.name }}
                            </span>
                            <template v-if="selectedSubcategory">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="px-2.5 py-1 bg-white border border-teal/40 rounded-full text-primary font-semibold">
                                    {{ selectedSubcategory.name }}
                                </span>
                            </template>
                            <template v-if="selectedSubSubcategory">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="px-2.5 py-1 bg-white border border-teal/40 rounded-full text-primary font-semibold">
                                    {{ selectedSubSubcategory.name }}
                                </span>
                            </template>
                        </div>

                        <!-- Subcategories (Level 2) -->
                        <div v-if="selectedCategory?.children?.length" class="mt-6 pt-6 border-t">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Select Subcategory</h3>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="sub in selectedCategory.children"
                                    :key="sub.id"
                                    @click="selectSubcategory(sub)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm border-2 transition-all',
                                        selectedSubcategory?.id === sub.id
                                            ? 'border-teal bg-teal text-primary font-bold shadow-md ring-2 ring-teal/40 scale-105'
                                            : 'border-gray-200 hover:border-teal/50 hover:bg-teal/5 text-gray-700'
                                    ]"
                                >
                                    <svg v-if="selectedSubcategory?.id === sub.id" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ sub.name }}
                                </button>
                            </div>
                        </div>

                        <!-- Sub-subcategories (Level 3) -->
                        <div v-if="selectedSubcategory?.children?.length" class="mt-6 pt-6 border-t">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Select Type</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                <button
                                    v-for="subSub in selectedSubcategory.children"
                                    :key="subSub.id"
                                    @click="selectSubSubcategory(subSub)"
                                    :class="[
                                        'relative flex items-center gap-2 px-4 py-3 rounded-lg text-sm border-2 transition-all text-left',
                                        selectedSubSubcategory?.id === subSub.id
                                            ? 'border-teal bg-teal/10 text-primary font-bold shadow-md ring-2 ring-teal/40'
                                            : 'border-gray-200 hover:border-teal/50 hover:bg-teal/5 text-gray-700'
                                    ]"
                                >
                                    <svg v-if="selectedSubSubcategory?.id === subSub.id" class="w-4 h-4 flex-shrink-0 text-teal-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ subSub.name }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Details -->
                    <div v-if="currentStep === 2" class="p-6">
                        <h2 class="text-lg font-bold text-primary mb-1">Include some details</h2>
                        <p class="text-sm text-gray-500 mb-6">Fill in the information about your item</p>
                        
                        <div v-if="loadingFields" class="text-center py-8">
                            <div class="animate-spin w-8 h-8 border-4 border-teal border-t-transparent rounded-full mx-auto"></div>
                            <p class="text-gray-500 mt-2">Loading fields...</p>
                        </div>

                        <div v-else class="space-y-6">
                            <!-- Dynamic Category Fields -->
                            <template v-for="field in categoryFields" :key="field.name">
                                
                                <!-- Button Group -->
                                <div v-if="field.type === 'button_group'">
                                    <label class="block text-sm font-semibold text-primary mb-2">
                                        {{ field.label }}<span v-if="field.required" class="text-red-500">*</span>
                                    </label>
                                    <div class="flex flex-wrap gap-3">
                                        <button
                                            v-for="option in field.options"
                                            :key="option.id"
                                            type="button"
                                            @click="toggleButtonOption(field, option)"
                                            :class="[
                                                'inline-flex items-center gap-1.5 px-5 py-2.5 border-2 rounded-lg text-sm transition-all',
                                                dynamicValues[field.name] === option.id
                                                    ? 'border-teal bg-teal/10 text-primary font-bold shadow-md ring-2 ring-teal/40'
                                                    : 'border-gray-300 text-gray-600 font-medium hover:border-teal/50 hover:bg-teal/5'
                                            ]"
                                        >
                                            <svg v-if="dynamicValues[field.name] === option.id" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            {{ option.name }}
                                        </button>
                                    </div>
                                    <p v-if="errors[field.name]" class="text-red-500 text-xs mt-1">{{ errors[field.name] }}</p>
                                </div>

                                <!-- Searchable Select -->
                                <div v-else-if="field.type === 'searchable_select'" class="dropdown-container">
                                    <label class="block text-sm font-semibold text-primary mb-2">
                                        {{ field.label }}<span v-if="field.required" class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <button
                                            type="button"
                                            @click.stop="openDropdown = openDropdown === field.name ? null : field.name"
                                            class="w-full flex items-center justify-between px-4 py-3 border rounded-lg text-left"
                                            :class="[
                                                errors[field.name] ? 'border-red-500' : 'border-gray-300',
                                                (field.depends_on && !dynamicValues[field.depends_on]) ? 'opacity-50 cursor-not-allowed' : ''
                                            ]"
                                            :disabled="field.depends_on && !dynamicValues[field.depends_on]"
                                        >
                                            <div class="flex items-center gap-2">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                                </svg>
                                                <span :class="dynamicSelections[field.name] ? 'text-primary' : 'text-gray-400'">
                                                    {{ (field.name === 'mobile_model_id' && loadingModels) || (field.name === 'car_model_id' && loadingCarModels) ? 'Loading...' : (dynamicSelections[field.name]?.name || field.placeholder || `Select ${field.label.toLowerCase()}`) }}
                                                </span>
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                        
                                        <div v-if="openDropdown === field.name" class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-64 overflow-hidden">
                                            <div class="p-2 border-b">
                                                <input 
                                                    v-model="dropdownSearches[field.name]"
                                                    type="text"
                                                    :placeholder="`Search ${field.label.toLowerCase()}...`"
                                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                                                    @click.stop
                                                />
                                            </div>
                                            <div class="overflow-y-auto max-h-48">
                                                <!-- Grouped Options (Popular/Others) -->
                                                <template v-if="isGroupedOptions(field)">
                                                    <template v-if="getPopularOptions(field).length">
                                                        <div class="px-4 py-2 text-xs font-semibold text-primary bg-gray-50">Popular Brand</div>
                                                        <button
                                                            v-for="option in getPopularOptions(field)"
                                                            :key="option.id"
                                                            @click="selectFieldOption(field, option)"
                                                            class="w-full px-4 py-2.5 text-left hover:bg-gray-50 text-sm text-gray-700"
                                                            :class="{ 'bg-teal/10 text-primary font-medium': dynamicValues[field.name] === option.id }"
                                                        >
                                                            {{ option.name }}
                                                        </button>
                                                    </template>
                                                    <template v-if="getOtherOptions(field).length">
                                                        <div class="px-4 py-2 text-xs font-semibold text-primary bg-gray-50">Others</div>
                                                        <button
                                                            v-for="option in getOtherOptions(field)"
                                                            :key="option.id"
                                                            @click="selectFieldOption(field, option)"
                                                            class="w-full px-4 py-2.5 text-left hover:bg-gray-50 text-sm text-gray-700"
                                                            :class="{ 'bg-teal/10 text-primary font-medium': dynamicValues[field.name] === option.id }"
                                                        >
                                                            {{ option.name }}
                                                        </button>
                                                    </template>
                                                </template>
                                                <!-- Flat Options -->
                                                <template v-else>
                                                    <button
                                                        v-for="option in getFilteredOptions(field)"
                                                        :key="option.id"
                                                        @click="selectFieldOption(field, option)"
                                                        class="w-full px-4 py-2.5 text-left hover:bg-gray-50 text-sm text-gray-700"
                                                        :class="{ 'bg-teal/10 text-primary font-medium': dynamicValues[field.name] === option.id }"
                                                    >
                                                        {{ option.name }}
                                                    </button>
                                                </template>
                                                <div v-if="getFilteredOptions(field).length === 0" class="px-4 py-3 text-sm text-gray-500 text-center">
                                                    No options found
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p v-if="errors[field.name]" class="text-red-500 text-xs mt-1">{{ errors[field.name] }}</p>
                                </div>

                                <!-- Number Input -->
                                <div v-else-if="field.type === 'number'">
                                    <label class="block text-sm font-semibold text-primary mb-2">
                                        {{ field.label }}<span v-if="field.required" class="text-red-500">*</span>
                                        <span v-if="field.info" class="ml-1 text-gray-400 cursor-help" :title="field.info">ⓘ</span>
                                    </label>
                                    <input 
                                        v-model="dynamicValues[field.name]"
                                        type="number"
                                        :min="field.min"
                                        :max="field.max"
                                        :placeholder="field.placeholder || ''"
                                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent"
                                        :class="errors[field.name] ? 'border-red-500' : 'border-gray-300'"
                                    />
                                    <p v-if="errors[field.name]" class="text-red-500 text-xs mt-1">{{ errors[field.name] }}</p>
                                </div>

                                <!-- Multi Select Modal (Features) -->
                                <div v-else-if="field.type === 'multi_select_modal'">
                                    <label class="block text-sm font-semibold text-primary mb-2">
                                        {{ field.label }}<span v-if="field.required" class="text-red-500">*</span>
                                    </label>
                                    <button
                                        type="button"
                                        @click="openFeaturesModal(field)"
                                        class="w-full flex items-center justify-between px-4 py-3 border rounded-lg text-left"
                                        :class="errors[field.name] ? 'border-red-500' : 'border-gray-300'"
                                    >
                                        <div class="flex flex-wrap items-center gap-2">
                                            <template v-if="getSelectedFeaturesCount(field) > 0">
                                                <span class="text-sm text-primary">{{ getSelectedFeaturesPreview(field) }}</span>
                                            </template>
                                            <span v-else class="text-gray-400">Select features</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span v-if="getSelectedFeaturesCount(field) > 0" class="text-xs bg-teal text-white px-2 py-0.5 rounded-full">
                                                {{ getSelectedFeaturesCount(field) }}
                                            </span>
                                            <span class="text-teal text-sm font-medium">Select more +</span>
                                        </div>
                                    </button>
                                    <p v-if="errors[field.name]" class="text-red-500 text-xs mt-1">{{ errors[field.name] }}</p>
                                </div>
                            </template>

                            <div v-if="categoryFields.length" class="border-t border-gray-200 pt-6"></div>

                            <!-- Ad Title -->
                            <div>
                                <label class="block text-sm font-semibold text-primary mb-2">Ad title*</label>
                                <input 
                                    v-model="form.title"
                                    type="text"
                                    maxlength="70"
                                    placeholder="Enter a descriptive title"
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent"
                                    :class="errors.title ? 'border-red-500' : 'border-gray-300'"
                                />
                                <div class="flex justify-between mt-1">
                                    <p v-if="errors.title" class="text-red-500 text-xs">{{ errors.title }}</p>
                                    <p class="text-xs text-gray-400 ml-auto">{{ form.title.length }}/70</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Mention the key features of your item (e.g. brand, model, age, type)</p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-semibold text-primary mb-2">Description*</label>
                                <textarea 
                                    v-model="form.description"
                                    rows="5"
                                    maxlength="4096"
                                    placeholder="Describe the item you're selling"
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent resize-none"
                                    :class="errors.description ? 'border-red-500' : 'border-gray-300'"
                                ></textarea>
                                <div class="flex justify-between mt-1">
                                    <p v-if="errors.description" class="text-red-500 text-xs">{{ errors.description }}</p>
                                    <p class="text-xs text-gray-400 ml-auto">{{ form.description.length }}/4096</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Include condition, features and reason for selling</p>
                            </div>

                            <!-- Location -->
                            <div class="dropdown-container">
                                <label class="block text-sm font-semibold text-primary mb-2">Location*</label>
                                <div class="relative">
                                    <button
                                        type="button"
                                        @click.stop="showLocationDropdown = !showLocationDropdown"
                                        class="w-full flex items-center justify-between px-4 py-3 border rounded-lg text-left"
                                        :class="errors.location ? 'border-red-500' : 'border-gray-300'"
                                    >
                                        <span :class="selectedLocation ? 'text-primary' : 'text-gray-400'">
                                            {{ selectedArea?.name || selectedLocation?.name || 'Select Location' }}
                                        </span>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    
                                    <div v-if="showLocationDropdown" class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-72 overflow-hidden">
                                        <div class="p-2 border-b">
                                            <input 
                                                v-model="locationSearch"
                                                type="text"
                                                placeholder="Search city..."
                                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                                                @click.stop
                                            />
                                        </div>
                                        <div class="overflow-y-auto max-h-52">
                                            <button
                                                v-for="location in filteredLocations"
                                                :key="location.id"
                                                @click="selectLocation(location)"
                                                class="w-full px-4 py-2.5 text-left hover:bg-gray-50 text-sm text-gray-700"
                                                :class="{ 'bg-teal/10 text-primary font-medium': selectedLocation?.id === location.id }"
                                            >
                                                {{ location.name }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <p v-if="errors.location" class="text-red-500 text-xs mt-1">{{ errors.location }}</p>
                            </div>

                            <!-- Area (if location selected) -->
                            <div v-if="selectedLocation?.children?.length" class="dropdown-container">
                                <label class="block text-sm font-semibold text-primary mb-2">Area</label>
                                <div class="relative">
                                    <button
                                        type="button"
                                        @click.stop="showAreaDropdown = !showAreaDropdown"
                                        class="w-full flex items-center justify-between px-4 py-3 border border-gray-300 rounded-lg text-left"
                                    >
                                        <span :class="selectedArea ? 'text-primary' : 'text-gray-400'">
                                            {{ selectedArea?.name || 'Select Area (Optional)' }}
                                        </span>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    
                                    <div v-if="showAreaDropdown" class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-64 overflow-hidden">
                                        <div class="p-2 border-b">
                                            <input 
                                                v-model="areaSearch"
                                                type="text"
                                                placeholder="Search area..."
                                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal"
                                                @click.stop
                                            />
                                        </div>
                                        <div class="overflow-y-auto max-h-48">
                                            <button
                                                v-for="area in filteredAreas"
                                                :key="area.id"
                                                @click="selectArea(area)"
                                                class="w-full px-4 py-2.5 text-left hover:bg-gray-50 text-sm text-gray-700"
                                                :class="{ 'bg-teal/10 text-primary font-medium': selectedArea?.id === area.id }"
                                            >
                                                {{ area.name }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-6"></div>

                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-semibold text-primary mb-2">Price*</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-teal font-medium">Rs</span>
                                    <input 
                                        v-model="form.price"
                                        type="number"
                                        placeholder="Enter Price"
                                        class="w-full pl-12 pr-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent"
                                        :class="errors.price ? 'border-red-500' : 'border-gray-300'"
                                    />
                                </div>
                                <p v-if="errors.price" class="text-red-500 text-xs mt-1">{{ errors.price }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Images -->
                    <div v-if="currentStep === 3" class="p-6">
                        <h2 class="text-lg font-bold text-primary mb-1">Upload Photos</h2>
                        <p class="text-sm text-gray-500 mb-6">Add up to 12 photos. First image will be the cover photo.</p>
                        
                        <p v-if="errors.images" class="text-red-500 text-sm mb-4">{{ errors.images }}</p>
                        
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            <label 
                                v-if="imagePreviews.length < 12"
                                class="aspect-square border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-teal hover:bg-teal/5 transition"
                            >
                                <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span class="text-xs text-gray-500">Add Photo</span>
                                <input 
                                    type="file"
                                    accept="image/*"
                                    multiple
                                    class="hidden"
                                    @change="handleImageUpload"
                                />
                            </label>
                            
                            <div 
                                v-for="(image, index) in imagePreviews"
                                :key="index"
                                class="aspect-square relative group rounded-lg overflow-hidden border border-gray-200"
                            >
                                <img :src="image.preview" :alt="`Image ${index + 1}`" class="w-full h-full object-cover"/>
                                
                                <span v-if="index === 0" class="absolute top-1 left-1 px-2 py-0.5 bg-primary text-white text-xs rounded">
                                    Cover
                                </span>
                                
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button
                                        v-if="index > 0"
                                        @click="moveImage(index, 0)"
                                        class="p-1.5 bg-white rounded-full text-gray-700 hover:bg-teal hover:text-primary"
                                        title="Set as cover"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                        </svg>
                                    </button>
                                    <button
                                        @click="removeImage(index)"
                                        class="p-1.5 bg-white rounded-full text-red-500 hover:bg-red-500 hover:text-white"
                                        title="Remove"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-xs text-gray-500 mt-4">
                            <span class="font-medium">Tips:</span> Use clear, well-lit photos. Show the item from multiple angles.
                        </p>
                    </div>

                    <!-- Step 4: Review -->
                    <div v-if="currentStep === 4" class="p-6">
                        <h2 class="text-lg font-bold text-primary mb-1">Review your ad</h2>
                        <p class="text-sm text-gray-500 mb-6">Make sure everything looks good before posting</p>
                        
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <div v-if="imagePreviews.length" class="aspect-video bg-gray-100">
                                <img :src="imagePreviews[0].preview" alt="Cover" class="w-full h-full object-contain"/>
                            </div>
                            
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-2xl font-bold text-primary">Rs {{ formatPrice(form.price) }}</p>
                                        <h3 class="text-lg text-gray-800 mt-1">{{ form.title }}</h3>
                                    </div>
                                </div>
                                
                                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mt-3">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        {{ selectedArea?.name || selectedLocation?.name }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        {{ selectedSubSubcategory?.name || selectedSubcategory?.name || selectedCategory?.name }}
                                    </span>
                                </div>

                                <!-- Dynamic Fields Summary -->
                                <div v-if="Object.keys(dynamicValues).length" class="mt-4 p-3 bg-gray-50 rounded-lg">
                                    <div class="grid grid-cols-2 gap-3 text-sm">
                                        <template v-for="field in categoryFields" :key="field.name">
                                            <!-- Regular field with selection -->
                                            <div v-if="dynamicSelections[field.name]">
                                                <span class="text-gray-500">{{ field.label }}:</span>
                                                <span class="text-primary font-medium ml-1">{{ dynamicSelections[field.name].name }}</span>
                                            </div>
                                            <!-- Number field -->
                                            <div v-else-if="field.type === 'number' && dynamicValues[field.name]">
                                                <span class="text-gray-500">{{ field.label }}:</span>
                                                <span class="text-primary font-medium ml-1">{{ dynamicValues[field.name] }}</span>
                                            </div>
                                            <!-- Features field -->
                                            <div v-else-if="field.type === 'multi_select_modal' && dynamicValues[field.name]?.length" class="col-span-2">
                                                <span class="text-gray-500">{{ field.label }}:</span>
                                                <span class="text-primary font-medium ml-1">{{ getSelectedFeaturesPreview(field) }}</span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <h4 class="font-semibold text-primary mb-2">Description</h4>
                                    <p class="text-sm text-gray-600 whitespace-pre-line">{{ form.description }}</p>
                                </div>

                                <div v-if="imagePreviews.length > 1" class="mt-4">
                                    <h4 class="font-semibold text-primary mb-2">Photos ({{ imagePreviews.length }})</h4>
                                    <div class="grid grid-cols-4 gap-2">
                                        <div v-for="(img, idx) in imagePreviews" :key="idx" class="aspect-square rounded overflow-hidden">
                                            <img :src="img.preview" alt="" class="w-full h-full object-cover"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between p-6 border-t border-gray-200">
                        <button 
                            v-if="currentStep > 1"
                            @click="prevStep"
                            class="px-6 py-2.5 border border-gray-300 rounded-lg font-medium text-gray-600 hover:text-primary hover:border-primary transition"
                        >
                            ← Back
                        </button>
                        <div v-else></div>
                        
                        <button 
                            v-if="currentStep < 4"
                            @click="nextStep"
                            class="px-8 py-2.5 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition"
                        >
                            Next →
                        </button>
                        <button 
                            v-else
                            @click="submitAd"
                            :disabled="form.processing"
                            class="px-8 py-2.5 bg-teal text-primary rounded-lg font-bold hover:bg-teal/90 transition disabled:opacity-50"
                        >
                            {{ form.processing ? 'Posting...' : 'Post Your Ad' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Modal -->
        <Teleport to="body">
            <div v-if="showFeaturesModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50" @click="showFeaturesModal = false"></div>
                <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[80vh] overflow-hidden flex flex-col">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-bold text-primary">{{ currentFeaturesField?.modal_title || 'Extra Features' }}</h3>
                        <button @click="showFeaturesModal = false" class="p-2 hover:bg-gray-100 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="flex-1 overflow-y-auto p-4">
                        <div v-for="group in currentFeaturesField?.options" :key="group.group" class="mb-6">
                            <h4 class="font-semibold text-primary mb-3">{{ group.group }}</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <label 
                                    v-for="item in group.items" 
                                    :key="item.id"
                                    class="flex items-center gap-2 p-2 border rounded-lg cursor-pointer hover:bg-gray-50 transition"
                                    :class="selectedFeatures.includes(item.id) ? 'border-teal bg-teal/5' : 'border-gray-200'"
                                >
                                    <input 
                                        type="checkbox" 
                                        :checked="selectedFeatures.includes(item.id)"
                                        @change="toggleFeature(item.id)"
                                        class="w-4 h-4 text-teal border-gray-300 rounded focus:ring-teal"
                                    />
                                    <span class="text-sm text-gray-700">{{ item.name }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="flex items-center justify-between p-4 border-t bg-gray-50">
                        <div class="flex gap-4">
                            <button @click="selectAllFeatures" class="text-sm text-teal hover:underline">Select all</button>
                            <span class="text-gray-300">|</span>
                            <button @click="clearAllFeatures" class="text-sm text-gray-500 hover:underline">Clear all</button>
                        </div>
                        <button 
                            @click="confirmFeatures"
                            class="px-6 py-2.5 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition"
                        >
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AppLayout>
</template>
