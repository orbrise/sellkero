<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    status: String
})

const submittedEmail = ref('')

const form = useForm({
    email: ''
})

const submit = () => {
    form.post('/forgot-password', {
        onSuccess: () => {
            submittedEmail.value = form.email
        }
    })
}
</script>

<template>
    <Head title="Forgot Password - SellKero" />

    <div class="min-h-screen flex">
        <!-- Left Side - Form -->
        <div class="flex-1 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">
                <!-- Logo -->
                <Link href="/" class="flex items-center justify-center mb-8">
                    <span class="text-3xl font-bold text-primary">Sell<span class="text-teal">Kero</span></span>
                </Link>

                <!-- Success State -->
                <div v-if="status && submittedEmail" class="text-center">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Check your email</h1>
                    <p class="text-gray-600 mb-6">
                        We sent a password reset link to<br>
                        <span class="font-semibold text-primary">{{ submittedEmail }}</span>
                    </p>
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-lg mb-6 text-left">
                        <p class="text-sm text-blue-800">
                            <strong>Didn't get it?</strong> Check your spam folder. The link expires in 60 minutes.
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="submittedEmail = ''; form.reset()"
                        class="text-teal hover:underline text-sm font-medium"
                    >
                        Try a different email
                    </button>
                    <div class="mt-8">
                        <Link href="/login" class="text-primary hover:text-primary/80 font-medium inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Login
                        </Link>
                    </div>
                </div>

                <!-- Form State -->
                <div v-else>
                    <div class="text-center mb-8">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Forgot your password?</h1>
                        <p class="text-gray-600">
                            No problem! Enter your email address and we'll send you a link to reset your password.
                        </p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6" novalidate>
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address
                            </label>
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                autocomplete="email"
                                inputmode="email"
                                autofocus
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-teal focus:border-transparent transition-all"
                                :class="form.errors.email ? 'border-red-500' : 'border-gray-300'"
                                placeholder="Enter your email"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
                        >
                            <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ form.processing ? 'Sending...' : 'Send Reset Link' }}
                        </button>
                    </form>

                    <!-- Back to Login -->
                    <div class="mt-8 text-center">
                        <Link href="/login" class="text-primary hover:text-primary/80 font-medium inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Login
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Image/Branding -->
        <div class="hidden lg:flex flex-1 bg-gradient-to-br from-primary to-primary/80 items-center justify-center p-12">
            <div class="text-center text-white max-w-lg">
                <div class="mb-8">
                    <svg class="w-32 h-32 mx-auto text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold mb-4">Reset Your Password</h2>
                <p class="text-white/80 text-lg mb-8">
                    Don't worry, it happens to the best of us. We'll help you get back into your account in no time.
                </p>
                <div class="bg-white/10 rounded-xl p-6">
                    <div class="flex items-center justify-center space-x-4 text-sm">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-teal" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Quick & Secure
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-teal" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Email Verified
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
