<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    stats: Object,
});
</script>

<template>
    <Head title="Dashboard - Admin" />
    
    <AdminLayout title="Dashboard">
        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Users</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ stats.total_users?.toLocaleString() || 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Listings -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Listings</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ stats.total_listings?.toLocaleString() || 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Listings -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Active Listings</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ stats.active_listings?.toLocaleString() || 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Categories</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ stats.total_categories?.toLocaleString() || 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Users</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="user in stats.recent_users"
                        :key="user.id"
                        class="p-4 flex items-center gap-4 hover:bg-gray-50 transition-colors"
                    >
                        <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-full flex items-center justify-center text-white font-medium">
                            {{ user.name?.charAt(0)?.toUpperCase() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ user.name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ user.email }}</p>
                        </div>
                        <span class="text-xs text-gray-400">
                            {{ new Date(user.created_at).toLocaleDateString() }}
                        </span>
                    </div>
                    <div v-if="!stats.recent_users?.length" class="p-8 text-center text-gray-500">
                        No users yet
                    </div>
                </div>
            </div>

            <!-- Recent Listings -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Listings</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="listing in stats.recent_listings"
                        :key="listing.id"
                        class="p-4 hover:bg-gray-50 transition-colors"
                    >
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-sm font-medium text-gray-800 truncate max-w-[200px]">{{ listing.title }}</p>
                            <span
                                :class="[
                                    'text-xs px-2 py-1 rounded-full font-medium capitalize',
                                    listing.status === 'approved' ? 'bg-green-50 text-green-600' :
                                    listing.status === 'pending' ? 'bg-yellow-50 text-yellow-600' :
                                    listing.status === 'rejected' ? 'bg-red-50 text-red-600' :
                                    listing.status === 'sold' ? 'bg-blue-50 text-blue-600' :
                                    'bg-gray-100 text-gray-600'
                                ]"
                            >
                                {{ listing.status }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500">
                                {{ listing.category?.name }} • {{ listing.user?.name }}
                            </p>
                            <p class="text-sm font-semibold text-teal-600">
                                Rs {{ listing.price?.toLocaleString() }}
                            </p>
                        </div>
                    </div>
                    <div v-if="!stats.recent_listings?.length" class="p-8 text-center text-gray-500">
                        No listings yet
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
