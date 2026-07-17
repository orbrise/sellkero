<script setup>
import { ref, computed } from 'vue';
import draggable from 'vuedraggable';

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['update:modelValue']);

const fields = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value),
});

const fieldTypes = [
    { id: 'text', name: 'Text Input', icon: 'T' },
    { id: 'number', name: 'Number Input', icon: '#' },
    { id: 'textarea', name: 'Text Area', icon: '¶' },
    { id: 'button_group', name: 'Button Group', icon: '⬚' },
    { id: 'searchable_select', name: 'Searchable Dropdown', icon: '▾' },
    { id: 'multi_select_modal', name: 'Multi-Select Modal', icon: '☰' },
];

const editingField = ref(null);
const showFieldModal = ref(false);
const newField = ref(createEmptyField());

function createEmptyField() {
    return {
        name: '',
        label: '',
        type: 'text',
        required: false,
        placeholder: '',
        options: [],
    };
}

function addField() {
    editingField.value = null;
    newField.value = createEmptyField();
    showFieldModal.value = true;
}

function editField(index) {
    editingField.value = index;
    newField.value = JSON.parse(JSON.stringify(fields.value[index]));
    showFieldModal.value = true;
}

function saveField() {
    // Generate name from label if not set
    if (!newField.value.name && newField.value.label) {
        newField.value.name = newField.value.label
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/^_+|_+$/g, '');
    }

    if (editingField.value !== null) {
        const updatedFields = [...fields.value];
        updatedFields[editingField.value] = newField.value;
        fields.value = updatedFields;
    } else {
        fields.value = [...fields.value, newField.value];
    }
    
    showFieldModal.value = false;
}

function removeField(index) {
    if (confirm('Are you sure you want to remove this field?')) {
        fields.value = fields.value.filter((_, i) => i !== index);
    }
}

function duplicateField(index) {
    const field = JSON.parse(JSON.stringify(fields.value[index]));
    field.name = field.name + '_copy';
    field.label = field.label + ' (Copy)';
    fields.value = [...fields.value, field];
}

// Options management
const optionInput = ref('');
const popularOptions = ref([]);
const otherOptions = ref([]);

function initOptions() {
    if (newField.value.options) {
        if (Array.isArray(newField.value.options) && !newField.value.options.popular) {
            // Simple array format
            popularOptions.value = [];
            otherOptions.value = newField.value.options.map(o => 
                typeof o === 'string' ? { id: o.toLowerCase().replace(/\s+/g, '_'), name: o } : o
            );
        } else if (newField.value.options.popular || newField.value.options.others) {
            // Grouped format
            popularOptions.value = newField.value.options.popular || [];
            otherOptions.value = newField.value.options.others || [];
        }
    } else {
        popularOptions.value = [];
        otherOptions.value = [];
    }
}

function addOption(isPopular = false) {
    if (!optionInput.value.trim()) return;
    
    const option = {
        id: optionInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '_'),
        name: optionInput.value.trim(),
    };
    
    if (isPopular) {
        popularOptions.value = [...popularOptions.value, option];
    } else {
        otherOptions.value = [...otherOptions.value, option];
    }
    
    optionInput.value = '';
    updateFieldOptions();
}

function removeOption(index, isPopular = false) {
    if (isPopular) {
        popularOptions.value = popularOptions.value.filter((_, i) => i !== index);
    } else {
        otherOptions.value = otherOptions.value.filter((_, i) => i !== index);
    }
    updateFieldOptions();
}

function updateFieldOptions() {
    if (popularOptions.value.length > 0) {
        newField.value.options = {
            popular: popularOptions.value,
            others: otherOptions.value,
        };
    } else {
        newField.value.options = otherOptions.value;
    }
}

const hasOptions = computed(() => 
    ['button_group', 'searchable_select', 'multi_select_modal'].includes(newField.value.type)
);

const getFieldTypeIcon = (type) => {
    return fieldTypes.find(t => t.id === type)?.icon || '?';
};

const getFieldTypeName = (type) => {
    return fieldTypes.find(t => t.id === type)?.name || type;
};
</script>

<template>
    <div>
        <!-- Fields list -->
        <draggable
            v-model="fields"
            item-key="name"
            handle=".drag-handle"
            class="space-y-3"
        >
            <template #item="{ element, index }">
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 hover:border-teal-300 transition-colors group">
                    <div class="flex items-center gap-4">
                        <!-- Drag handle -->
                        <div class="drag-handle cursor-move text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                            </svg>
                        </div>
                        
                        <!-- Field type icon -->
                        <div class="w-10 h-10 bg-white rounded-lg border border-gray-200 flex items-center justify-center font-mono text-gray-600">
                            {{ getFieldTypeIcon(element.type) }}
                        </div>
                        
                        <!-- Field info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-gray-800">{{ element.label }}</span>
                                <span v-if="element.required" class="text-xs bg-red-50 text-red-600 px-2 py-0.5 rounded-full">Required</span>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <code class="text-xs text-gray-500 bg-gray-200 px-1.5 py-0.5 rounded">{{ element.name }}</code>
                                <span class="text-xs text-gray-400">{{ getFieldTypeName(element.type) }}</span>
                                <span v-if="element.options?.length || element.options?.popular" class="text-xs text-gray-400">
                                    • {{ (element.options?.length || 0) + (element.options?.popular?.length || 0) + (element.options?.others?.length || 0) }} options
                                </span>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button
                                type="button"
                                @click="duplicateField(index)"
                                class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                title="Duplicate"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                @click="editField(index)"
                                class="p-2 text-gray-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition-colors"
                                title="Edit"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                @click="removeField(index)"
                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                title="Remove"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </draggable>

        <!-- Empty state -->
        <div v-if="fields.length === 0" class="text-center py-12 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <p class="text-gray-500 mb-4">No custom fields defined</p>
        </div>

        <!-- Add field button -->
        <button
            type="button"
            @click="addField"
            class="mt-4 w-full py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-teal-400 hover:text-teal-600 transition-colors flex items-center justify-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Field
        </button>

        <!-- Field Modal -->
        <Teleport to="body">
            <div
                v-if="showFieldModal"
                class="fixed inset-0 z-50 overflow-y-auto"
            >
                <div class="flex min-h-full items-center justify-center p-4">
                    <!-- Backdrop -->
                    <div class="fixed inset-0 bg-black/50" @click="showFieldModal = false"></div>
                    
                    <!-- Modal -->
                    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <!-- Header -->
                        <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ editingField !== null ? 'Edit Field' : 'Add New Field' }}
                            </h3>
                            <button
                                @click="showFieldModal = false"
                                class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Body -->
                        <div class="p-6 space-y-6">
                            <!-- Field Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Field Type</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <button
                                        v-for="type in fieldTypes"
                                        :key="type.id"
                                        type="button"
                                        @click="newField.type = type.id; initOptions()"
                                        :class="[
                                            'p-3 rounded-xl border-2 text-left transition-all',
                                            newField.type === type.id
                                                ? 'border-teal-500 bg-teal-50'
                                                : 'border-gray-200 hover:border-gray-300'
                                        ]"
                                    >
                                        <div class="flex items-center gap-2">
                                            <span class="w-8 h-8 bg-white rounded-lg border flex items-center justify-center font-mono text-gray-600">
                                                {{ type.icon }}
                                            </span>
                                            <span class="text-sm font-medium text-gray-700">{{ type.name }}</span>
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!-- Label & Name -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Label <span class="text-red-500">*</span></label>
                                    <input
                                        type="text"
                                        v-model="newField.label"
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                        placeholder="e.g., Brand"
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Field Name</label>
                                    <input
                                        type="text"
                                        v-model="newField.name"
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 font-mono text-sm"
                                        placeholder="Auto-generated from label"
                                    />
                                </div>
                            </div>

                            <!-- Placeholder -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Placeholder</label>
                                <input
                                    type="text"
                                    v-model="newField.placeholder"
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                    placeholder="e.g., Select brand"
                                />
                            </div>

                            <!-- Required toggle -->
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" v-model="newField.required" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-teal-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-500"></div>
                                </label>
                                <span class="text-sm font-medium text-gray-700">Required field</span>
                            </div>

                            <!-- Options (for select types) -->
                            <div v-if="hasOptions" class="space-y-4">
                                <div class="border-t pt-6">
                                    <h4 class="text-sm font-semibold text-gray-800 mb-4">Options</h4>
                                    
                                    <!-- Add option input -->
                                    <div class="flex gap-2 mb-4">
                                        <input
                                            type="text"
                                            v-model="optionInput"
                                            @keyup.enter="addOption(false)"
                                            class="flex-1 px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                            placeholder="Type option and press Enter"
                                        />
                                        <button
                                            type="button"
                                            @click="addOption(false)"
                                            class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200"
                                        >
                                            Add
                                        </button>
                                        <button
                                            type="button"
                                            @click="addOption(true)"
                                            class="px-4 py-2 bg-teal-50 text-teal-600 rounded-xl hover:bg-teal-100"
                                        >
                                            Add Popular
                                        </button>
                                    </div>

                                    <!-- Popular options -->
                                    <div v-if="popularOptions.length > 0" class="mb-4">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Popular</p>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                v-for="(opt, idx) in popularOptions"
                                                :key="'pop-' + idx"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-teal-50 text-teal-700 rounded-lg text-sm"
                                            >
                                                {{ opt.name }}
                                                <button
                                                    type="button"
                                                    @click="removeOption(idx, true)"
                                                    class="text-teal-400 hover:text-teal-600"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Other options -->
                                    <div v-if="otherOptions.length > 0">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                                            {{ popularOptions.length > 0 ? 'Others' : 'Options' }}
                                        </p>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                v-for="(opt, idx) in otherOptions"
                                                :key="'other-' + idx"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm"
                                            >
                                                {{ opt.name }}
                                                <button
                                                    type="button"
                                                    @click="removeOption(idx, false)"
                                                    class="text-gray-400 hover:text-gray-600"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                    <p v-if="otherOptions.length === 0 && popularOptions.length === 0" class="text-sm text-gray-400 text-center py-4">
                                        No options added yet
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="sticky bottom-0 bg-gray-50 border-t border-gray-100 px-6 py-4 flex items-center justify-end gap-3">
                            <button
                                type="button"
                                @click="showFieldModal = false"
                                class="px-4 py-2 text-gray-600 font-medium rounded-xl hover:bg-gray-200 transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                type="button"
                                @click="saveField"
                                :disabled="!newField.label"
                                class="px-6 py-2 bg-teal-500 text-white font-medium rounded-xl hover:bg-teal-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ editingField !== null ? 'Update Field' : 'Add Field' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>
