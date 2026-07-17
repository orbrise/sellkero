<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { debounce } from 'lodash';

const props = defineProps({
    categories: Object,
    parentCategories: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const selectedParent = ref(props.filters?.parent_id || '');

// Debounced search
const performSearch = debounce(() => {
    router.get('/admin/categories', {
        search: search.value || undefined,
        parent_id: selectedParent.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, selectedParent], performSearch);

const deleteCategory = (category) => {
    if (confirm(`Are you sure you want to delete "${category.name}"?`)) {
        router.delete(`/admin/categories/${category.id}`);
    }
};

const getBreadcrumb = () => {
    if (!selectedParent.value) return null;
    const parent = props.parentCategories.find(p => p.id == selectedParent.value);
    return parent?.name;
};
</script>

<template>
    <Head title="Categories - Admin" />
    
    <AdminLayout title="Categories">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-1" v-if="getBreadcrumb()">
                    <Link href="/admin/categories" class="hover:text-teal-600">All Categories</Link>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-gray-800 font-medium">{{ getBreadcrumb() }}</span>
                </div>
                <p class="text-sm text-gray-500">{{ categories.total }} categories found</p>
            </div>
            <Link
                href="/admin/categories/create"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-teal-500 to-teal-600 text-white font-medium rounded-xl shadow-lg shadow-teal-500/30 hover:shadow-xl transition-all"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Category
            </Link>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input
                        type="text"
                        v-model="search"
                        placeholder="Search categories..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                    />
                </div>
                
                <!-- Parent filter -->
                <select
                    v-model="selectedParent"
                    class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all bg-white min-w-[200px]"
                >
                    <option value="">All Main Categories</option>
                    <option v-for="parent in parentCategories" :key="parent.id" :value="parent.id">
                        {{ parent.name }}
                    </option>
                </select>
            </div>
        </div>

        <!-- Categories table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Name</th>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Slug</th>
                            <th class="text-center py-4 px-6 text-sm font-semibold text-gray-600">Subcategories</th>
                            <th class="text-center py-4 px-6 text-sm font-semibold text-gray-600">Custom Fields</th>
                            <th class="text-right py-4 px-6 text-sm font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr
                            v-for="category in categories.data"
                            :key="category.id"
                            class="hover:bg-gray-50 transition-colors"
                        >
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-teal-50 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-800">{{ category.name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <code class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ category.slug }}</code>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <Link
                                    v-if="category.children_count > 0"
                                    :href="`/admin/categories?parent_id=${category.id}`"
                                    class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-medium"
                                >
                                    {{ category.children_count }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </Link>
                                <span v-else class="text-gray-400">0</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium',
                                        category.form_fields?.length > 0
                                            ? 'bg-green-50 text-green-600'
                                            : 'bg-gray-100 text-gray-500'
                                    ]"
                                >
                                    {{ category.form_fields?.length || 0 }} fields
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/admin/categories/${category.id}/edit`"
                                        class="p-2 text-gray-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition-colors"
                                        title="Edit"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </Link>
                                    <button
                                        @click="deleteCategory(category)"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Empty state -->
            <div v-if="categories.data.length === 0" class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                </svg>
                <p class="text-gray-500 mb-4">No categories found</p>
                <Link
                    href="/admin/categories/create"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-teal-500 text-white font-medium rounded-xl hover:bg-teal-600 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create First Category
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="categories.last_page > 1" class="p-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing {{ categories.from }} to {{ categories.to }} of {{ categories.total }} results
                </p>
                <div class="flex gap-2">
                    <Link
                        v-for="link in categories.links"
                        :key="link.label"
                        :href="link.url"
                        :class="[
                            'px-3 py-2 text-sm rounded-lg transition-colors',
                            link.active
                                ? 'bg-teal-500 text-white'
                                : link.url
                                    ? 'text-gray-600 hover:bg-gray-100'
                                    : 'text-gray-300 cursor-not-allowed'
                        ]"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
