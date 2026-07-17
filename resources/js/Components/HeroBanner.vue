<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="relative rounded-lg overflow-hidden" style="background: linear-gradient(135deg, #ff6b35 0%, #ff8a5c 60%, #ffb088 100%);">
        <div class="flex flex-col md:flex-row items-center justify-between px-8 md:px-16 py-10 md:py-12">
            <!-- Logo Circle -->
            <div class="hidden md:flex w-28 h-28 rounded-full bg-white/20 items-center justify-center mr-8 flex-shrink-0">
                <span class="text-4xl font-black text-white drop-shadow">SK</span>
            </div>
            
            <!-- Text -->
            <div class="text-center md:text-left flex-1 z-10">
                <h2 class="text-2xl md:text-4xl font-bold text-white mb-1">READY TO SELL</h2>
                <div class="text-4xl md:text-6xl font-black text-white mb-3" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.15);">6X FASTER?</div>
                <p class="text-lg md:text-xl text-white/90 mb-5">Feature your ad today!</p>
                <Link href="/post-ad" class="inline-block px-6 py-3 bg-white text-primary font-bold rounded shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                    Ready to Sell 6x Faster
                </Link>
            </div>
            
            <!-- Phone Mockup -->
            <div class="hidden lg:block relative ml-8">
                <div class="w-52 h-80 bg-white rounded-3xl shadow-2xl p-3 rotate-6">
                    <div class="h-full bg-gray-50 rounded-2xl overflow-hidden p-3">
                        <div class="w-full h-28 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg mb-3"></div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-primary">Rs 6,800,000</span>
                            <span class="text-[9px] font-bold bg-coral text-primary px-1.5 py-0.5 rounded">FEATURED</span>
                        </div>
                        <div class="h-2 bg-gray-300 rounded w-full mb-1.5"></div>
                        <div class="h-2 bg-gray-200 rounded w-3/4"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Decorative -->
        <div class="absolute bottom-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/10 to-transparent"></div>
    </div>
</template>
