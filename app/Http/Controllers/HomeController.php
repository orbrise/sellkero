<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        // Get search query
        $search = $request->input('q');
        $locationId = $request->input('location');
        $categoryId = $request->input('category');
        
        // Build listings query
        $listingsQuery = Listing::query()
            ->where('status', 'approved')
            ->where('is_active', true)
            ->with(['images', 'location', 'category']);
        
        // Apply search filter
        if ($search) {
            $listingsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Apply location filter
        if ($locationId) {
            $listingsQuery->where('location_id', $locationId);
        }
        
        // Apply category filter
        if ($categoryId) {
            // Include subcategories
            $categoryIds = Category::where('id', $categoryId)
                ->orWhere('parent_id', $categoryId)
                ->pluck('id');
            $listingsQuery->whereIn('category_id', $categoryIds);
        }
        
        // Get fresh listings (latest)
        $freshListings = (clone $listingsQuery)
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        
        // Get featured/popular listings (most viewed)
        $featuredListings = Listing::query()
            ->where('status', 'approved')
            ->where('is_active', true)
            ->with(['images', 'location', 'category'])
            ->orderBy('views_count', 'desc')
            ->take(8)
            ->get();
        
        // Get parent categories with listing counts
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->withCount(['listings' => function ($query) {
                $query->where('status', 'approved')->where('is_active', true);
            }])
            ->orderBy('sort_order')
            ->get();
        
        return Inertia::render('Home', [
            'freshListings' => $freshListings,
            'featuredListings' => $featuredListings,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'location' => $locationId,
                'category' => $categoryId,
            ],
        ]);
    }
}
