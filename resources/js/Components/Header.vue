<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const topLocations = computed(() => page.props.topLocations || []);
const topCategories = computed(() => page.props.topCategories || []);

const selectedLocationId = ref(page.props.filters?.location || '');
const searchQuery = ref(page.props.filters?.q || '');
const showLocationDropdown = ref(false);
const showUserDropdown = ref(false);

const selectedLocationLabel = computed(() => {
    if (!selectedLocationId.value) return 'All Pakistan';
    const found = topLocations.value.find((l) => String(l.id) === String(selectedLocationId.value));
    return found ? found.name : 'All Pakistan';
});

const selectLocation = (loc) => {
    selectedLocationId.value = loc ? loc.id : '';
    showLocationDropdown.value = false;
};

const submitSearch = () => {
    const params = {};
    if (searchQuery.value.trim()) params.q = searchQuery.value.trim();
    if (selectedLocationId.value) params.location = selectedLocationId.value;
    router.get('/search', params);
};

const logout = () => {
    router.post('/logout');
};

const closeAll = (e) => {
    if (!e.target.closest('.loc-drop')) showLocationDropdown.value = false;
    if (!e.target.closest('.user-drop')) showUserDropdown.value = false;
};

onMounted(() => document.addEventListener('click', closeAll));
onUnmounted(() => document.removeEventListener('click', closeAll));
</script>

<template>
    <header class="bg-slate-100 shadow-sm sticky top-0 z-50">
        <!-- Top Header Bar -->
        <div class="bg-slate-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <Link href="/" class="flex-shrink-0">
                        <span class="text-3xl font-extrabold">
                            <span class="text-primary">Sell</span><span class="text-teal">Kero</span>
                        </span>
                    </Link>

                    <!-- Motors & Property -->
                    <div class="hidden lg:flex items-center gap-4 ml-8">
                        <Link href="/motors" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-white/50 transition">
                            <div class="w-11 h-11 bg-slate-200 rounded-md flex items-center justify-center">
                                <svg class="w-7 h-5" viewBox="0 0 40 24" fill="none">
                                    <path d="M4 18h32v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3z" fill="#002f34"/>
                                    <path d="M8 12l3-6h18l3 6H8z" fill="#23e5db"/>
                                    <path d="M4 12h32v6H4v-6z" fill="#002f34"/>
                                    <circle cx="10" cy="18" r="2.5" fill="#fff"/>
                                    <circle cx="30" cy="18" r="2.5" fill="#fff"/>
                                </svg>
                            </div>
                            <span class="font-semibold text-primary">Motors</span>
                        </Link>
                        <Link href="/property" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-white/50 transition">
                            <div class="w-11 h-11 bg-amber-100 rounded-md flex items-center justify-center">
                                <svg class="w-7 h-7" viewBox="0 0 28 28" fill="none">
                                    <path d="M14 3L3 12v13a1 1 0 001 1h20a1 1 0 001-1V12L14 3z" fill="#ff6b35"/>
                                    <rect x="10" y="15" width="8" height="11" fill="#fff"/>
                                </svg>
                            </div>
                            <span class="font-semibold text-primary">Property</span>
                        </Link>
                    </div>

                    <div class="flex-1"></div>

                    <!-- Right Icons -->
                    <div class="flex items-center gap-2">
                        <button class="p-2 hover:bg-white/50 rounded-full transition">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </button>
                        <button class="p-2 hover:bg-white/50 rounded-full transition relative">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-slate-100"></span>
                        </button>
                        <button class="p-2 hover:bg-white/50 rounded-full transition">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </button>

                        <!-- User -->
                        <div class="relative user-drop ml-1">
                            <button @click.stop="showUserDropdown = !showUserDropdown" class="flex items-center gap-1 p-1 hover:bg-white/50 rounded-full transition">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal to-cyan-400 flex items-center justify-center">
                                    <span v-if="user" class="text-white font-bold text-sm">{{ user.name.charAt(0).toUpperCase() }}</span>
                                    <svg v-else class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 10a4 4 0 100-8 4 4 0 000 8zm-7 8a7 7 0 0114 0H3z"/>
                                    </svg>
                                </div>
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div v-if="showUserDropdown" class="absolute right-0 top-full mt-2 w-52 bg-white rounded-lg shadow-dropdown py-2 z-50">
                                <template v-if="user">
                                    <div class="px-4 py-2.5 border-b">
                                        <p class="font-semibold text-primary">{{ user.name }}</p>
                                        <p class="text-sm text-gray-500">{{ user.email }}</p>
                                    </div>
                                    <Link href="/my-ads" class="block px-4 py-2.5 text-primary hover:bg-gray-50">My Ads</Link>
                                    <Link href="/favorites" class="block px-4 py-2.5 text-primary hover:bg-gray-50">Favorites</Link>
                                    <Link href="/messages" class="block px-4 py-2.5 text-primary hover:bg-gray-50">Messages</Link>
                                    <hr class="my-1">
                                    <button @click="logout" class="w-full text-left px-4 py-2.5 text-red-600 hover:bg-gray-50">Logout</button>
                                </template>
                                <template v-else>
                                    <Link href="/login" class="block px-4 py-2.5 text-primary hover:bg-gray-50">Login</Link>
                                    <Link href="/register" class="block px-4 py-2.5 text-primary hover:bg-gray-50">Register</Link>
                                    <hr class="my-1">
                                    <Link href="/my-ads" class="block px-4 py-2.5 text-primary hover:bg-gray-50">My Ads</Link>
                                </template>
                            </div>
                        </div>

                        <!-- SELL Button -->
                        <Link href="/post-ad" class="sell-button hidden md:flex items-center gap-2 px-6 py-2.5 font-bold text-primary ml-3 hover:shadow-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>SELL</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-slate-100 pb-2">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex gap-2">
                    <!-- Location -->
                    <div class="relative loc-drop">
                        <button @click.stop="showLocationDropdown = !showLocationDropdown"
                            class="flex items-center justify-between w-52 h-12 px-3 bg-white border-2 border-primary rounded">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-primary font-medium truncate">{{ selectedLocationLabel }}</span>
                            </div>
                            <svg class="w-5 h-5 text-primary transition-transform" :class="{ 'rotate-180': showLocationDropdown }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div v-if="showLocationDropdown" class="absolute top-full left-0 mt-1 w-64 bg-white border border-gray-200 rounded-lg shadow-dropdown z-50 py-1 max-h-72 overflow-y-auto">
                            <button type="button" @click="selectLocation(null)"
                                class="w-full text-left px-3 py-2 text-primary text-sm hover:bg-gray-50 font-medium"
                                :class="{ 'bg-light': !selectedLocationId }">
                                All Pakistan
                            </button>
                            <hr class="my-1">
                            <button v-for="loc in topLocations" :key="loc.id" type="button" @click="selectLocation(loc)"
                                class="w-full text-left px-3 py-2 text-primary text-sm hover:bg-gray-50"
                                :class="{ 'bg-light': String(selectedLocationId) === String(loc.id) }">
                                {{ loc.name }}
                            </button>
                        </div>
                    </div>

                    <!-- Search -->
                    <form @submit.prevent="submitSearch" class="flex flex-1">
                        <input v-model="searchQuery" type="text" placeholder="Find Cars, Mobile Phones and more..."
                            class="flex-1 h-12 px-4 bg-white border-2 border-primary border-r-0 rounded-l text-primary placeholder-gray-400 focus:outline-none"/>
                        <button type="submit" class="h-12 px-6 bg-primary text-white rounded-r font-medium flex items-center gap-2 hover:bg-primary/90 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="hidden sm:inline">Search</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Category Nav -->
        <div class="bg-white border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center gap-6 py-2 overflow-x-auto">
                    <button class="flex items-center gap-1 font-bold text-primary whitespace-nowrap">
                        <span>All Categories</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <Link v-for="cat in topCategories" :key="cat.id" :href="`/category/${cat.slug}`"
                        class="text-primary hover:text-primary/70 whitespace-nowrap font-medium transition">
                        {{ cat.name }}
                    </Link>
                </div>
            </div>
        </div>
    </header>
</template>
