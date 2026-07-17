<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Location;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('q', '');
        $locationId = $request->input('location');
        $categoryId = $request->input('category');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $condition = $request->input('condition');
        $sortBy = $request->input('sort', 'newest');
        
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
            // Include child locations
            $locationIds = Location::where('id', $locationId)
                ->orWhere('parent_id', $locationId)
                ->pluck('id');
            $listingsQuery->whereIn('location_id', $locationIds);
        }
        
        // Apply category filter
        if ($categoryId) {
            // Include subcategories
            $categoryIds = $this->getAllCategoryIds($categoryId);
            $listingsQuery->whereIn('category_id', $categoryIds);
        }
        
        // Apply price filters
        if ($minPrice) {
            $listingsQuery->where('price', '>=', $minPrice);
        }
        
        if ($maxPrice) {
            $listingsQuery->where('price', '<=', $maxPrice);
        }
        
        // Apply condition filter
        if ($condition) {
            $listingsQuery->where('condition', $condition);
        }
        
        // Apply sorting
        switch ($sortBy) {
            case 'price_low':
                $listingsQuery->orderBy('price', 'asc');
                break;
            case 'price_high':
                $listingsQuery->orderBy('price', 'desc');
                break;
            case 'popular':
                $listingsQuery->orderBy('views_count', 'desc');
                break;
            case 'newest':
            default:
                $listingsQuery->orderBy('created_at', 'desc');
                break;
        }
        
        // Paginate results
        $listings = $listingsQuery->paginate(24)->withQueryString();
        
        // Get categories for filter
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();
        
        // Get locations for filter
        $locations = Location::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('name');
            }])
            ->orderBy('name')
            ->get();
        
        // Get selected category/location names for display
        $selectedCategory = $categoryId ? Category::find($categoryId) : null;
        $selectedLocation = $locationId ? Location::find($locationId) : null;
        
        return Inertia::render('Search', [
            'listings' => $listings,
            'categories' => $categories,
            'locations' => $locations,
            'filters' => [
                'q' => $search,
                'location' => $locationId,
                'category' => $categoryId,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'condition' => $condition,
                'sort' => $sortBy,
            ],
            'selectedCategory' => $selectedCategory,
            'selectedLocation' => $selectedLocation,
        ]);
    }
    
    /**
     * Get all category IDs including descendants
     */
    private function getAllCategoryIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $children = Category::where('parent_id', $categoryId)
            ->where('is_active', true)
            ->pluck('id');
        
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getAllCategoryIds($childId));
        }
        
        return $ids;
    }
}
