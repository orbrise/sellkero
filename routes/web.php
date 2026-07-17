<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CategoryFieldsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Search route
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Category routes
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Listing routes
Route::get('/listing/{id}', [ListingController::class, 'show'])->name('listing.show');

// API routes for dynamic form fields
Route::prefix('api')->group(function () {
    Route::get('/category/{category}/fields', [CategoryFieldsController::class, 'getFields'])->name('api.category.fields');
    Route::get('/mobile-brands/{brand}/models', [CategoryFieldsController::class, 'getModels'])->name('api.mobile.models');
    Route::get('/car-makes/{make}/models', [CategoryFieldsController::class, 'getCarModels'])->name('api.car.models');
    Route::get('/locations', [CategoryFieldsController::class, 'getLocations'])->name('api.locations');
});

// Auth routes - Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'handleLogin']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'handleRegister']);
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'handleForgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'handleResetPassword'])->name('password.update');
});

// Auth routes - Authenticated only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/post-ad', [ListingController::class, 'create'])->name('listing.create');
    Route::post('/post-ad', [ListingController::class, 'store'])->name('listing.store');
});
