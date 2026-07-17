<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CarMake;
use App\Models\CarModel;
use App\Models\Location;
use App\Models\MobileBrand;
use App\Models\MobileModel;
use App\Models\SmartWatchBrand;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryFieldsController extends Controller
{
    /**
     * Get category-specific fields for posting ads
     */
    public function getFields(Request $request, Category $category): JsonResponse
    {
        $fields = $category->form_fields ?? [];
        
        // Process fields to add dynamic data from database
        foreach ($fields as &$field) {
            // If field has a source (like mobile_brands), fetch from database
            if (isset($field['source'])) {
                if ($field['source'] === 'mobile_brands') {
                    $field['options'] = MobileBrand::active()->ordered()->get(['id', 'name', 'slug']);
                } elseif ($field['source'] === 'smart_watch_brands') {
                    $popularBrands = SmartWatchBrand::where('is_popular', true)->orderBy('name')->get(['id', 'name', 'slug']);
                    $otherBrands = SmartWatchBrand::where('is_popular', false)->orderBy('name')->get(['id', 'name', 'slug']);
                    $field['options'] = [
                        'popular' => $popularBrands,
                        'others' => $otherBrands,
                    ];
                } elseif ($field['source'] === 'car_makes') {
                    $popularMakes = CarMake::active()->where('is_popular', true)->orderBy('name')->get(['id', 'name', 'slug']);
                    $otherMakes = CarMake::active()->where('is_popular', false)->orderBy('name')->get(['id', 'name', 'slug']);
                    $field['options'] = [
                        'popular' => $popularMakes,
                        'others' => $otherMakes,
                    ];
                } elseif ($field['source'] === 'locations') {
                    $field['options'] = Location::whereNull('parent_id')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
                }
            }
        }
        
        return response()->json([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'parent_id' => $category->parent_id,
            ],
            'fields' => $fields,
        ]);
    }

    /**
     * Get models for a specific mobile brand
     */
    public function getModels(MobileBrand $brand): JsonResponse
    {
        $models = $brand->models()->active()->ordered()->get(['id', 'name', 'slug']);
        
        return response()->json([
            'brand_id' => $brand->id,
            'models' => $models,
        ]);
    }

    /**
     * Get models for a specific car make
     */
    public function getCarModels(CarMake $make): JsonResponse
    {
        $models = $make->models()->active()->orderBy('name')->get(['id', 'name', 'slug']);
        
        return response()->json([
            'make_id' => $make->id,
            'models' => $models,
        ]);
    }

    /**
     * Get all locations with their areas
     */
    public function getLocations(): JsonResponse
    {
        $locations = Location::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('name');
            }])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);
        
        return response()->json([
            'locations' => $locations,
        ]);
    }
}
