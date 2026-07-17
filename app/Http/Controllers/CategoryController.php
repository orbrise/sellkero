<?php

namespace App\Http\Controllers;

use App\Models\CarMake;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Location;
use App\Models\MobileBrand;
use App\Models\MobileModel;
use App\Models\SmartWatchBrand;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    /**
     * Columns on `listings` that can be filtered from the sidebar.
     * Type hint used to pick UI + query strategy.
     */
    private const FILTERABLE_COLUMNS = [
        // string / enum
        'condition' => 'string',
        'fuel_type' => 'string',
        'transmission' => 'string',
        'body_type' => 'string',
        'color' => 'string',
        'registration_city' => 'string',
        'car_documents' => 'string',
        'assembly' => 'string',
        'pta_status' => 'string',
        'device_type' => 'string',
        'accessory_type' => 'string',
        // foreign keys
        'mobile_brand_id' => 'int',
        'mobile_model_id' => 'int',
        'car_make_id' => 'int',
        'car_model_id' => 'int',
        'smart_watch_brand_id' => 'int',
        // numeric ranges
        'year' => 'range',
        'kms_driven' => 'range',
        'number_of_seats' => 'range',
        'number_of_owners' => 'range',
    ];

    public function show(Request $request, string $slug): Response
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['parent', 'children' => function ($query) {
                $query->where('is_active', true)
                    ->withCount(['listings' => function ($q) {
                        $q->where('status', 'approved')->where('is_active', true);
                    }])
                    ->orderBy('sort_order');
            }])
            ->withCount(['listings' => function ($query) {
                $query->where('status', 'approved')->where('is_active', true);
            }])
            ->firstOrFail();

        $categoryIds = $this->getAllDescendantIds($category->id);
        $categoryIds[] = $category->id;

        $listingsQuery = Listing::query()
            ->whereIn('category_id', $categoryIds)
            ->where('status', 'approved')
            ->where('is_active', true)
            ->with(['images', 'location', 'category']);

        // Standard filters
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sortBy = $request->input('sort', 'newest');
        $search = $request->input('q');
        $locationId = $request->input('location');

        if ($minPrice) {
            $listingsQuery->where('price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $listingsQuery->where('price', '<=', $maxPrice);
        }
        if ($search) {
            $listingsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($locationId) {
            $childLocationIds = Location::where('id', $locationId)
                ->orWhere('parent_id', $locationId)
                ->pluck('id');
            $listingsQuery->whereIn('location_id', $childLocationIds);
        }

        // Category-specific dynamic filters
        $customFilters = $this->applyDynamicFieldFilters($listingsQuery, $category, $request);

        // Sort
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

        $listings = $listingsQuery->paginate(24)->withQueryString();

        $breadcrumbs = $this->buildBreadcrumbs($category);

        $topLocations = Location::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('CategoryListing', [
            'category' => $category,
            'listings' => $listings,
            'breadcrumbs' => $breadcrumbs,
            'topLocations' => $topLocations,
            'fieldSources' => $this->loadFieldSources($category),
            'filterableFields' => $this->getFilterableFieldsMeta($category),
            'filters' => array_merge([
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'condition' => $request->input('condition'),
                'sort' => $sortBy,
                'q' => $search,
                'location' => $locationId,
            ], $customFilters),
        ]);
    }

    /**
     * Apply category-specific filters based on form_fields definitions.
     * Returns the applied filter values (so they can be echoed back to the frontend).
     */
    private function applyDynamicFieldFilters(Builder $query, Category $category, Request $request): array
    {
        $applied = [];
        $formFields = $category->form_fields ?? [];

        foreach ($formFields as $field) {
            $name = $field['name'] ?? null;
            if (!$name || !isset(self::FILTERABLE_COLUMNS[$name])) {
                continue;
            }

            $columnType = self::FILTERABLE_COLUMNS[$name];

            if ($columnType === 'range') {
                $min = $request->input("{$name}_min");
                $max = $request->input("{$name}_max");
                if ($min !== null && $min !== '') {
                    $query->where($name, '>=', $min);
                    $applied["{$name}_min"] = $min;
                }
                if ($max !== null && $max !== '') {
                    $query->where($name, '<=', $max);
                    $applied["{$name}_max"] = $max;
                }
                continue;
            }

            $value = $request->input($name);
            if ($value === null || $value === '') {
                continue;
            }

            if (is_array($value)) {
                $value = array_values(array_filter($value, fn ($v) => $v !== null && $v !== ''));
                if (empty($value)) {
                    continue;
                }
                $query->whereIn($name, $value);
            } else {
                $query->where($name, $value);
            }
            $applied[$name] = $value;
        }

        return $applied;
    }

    /**
     * Metadata for the FilterSidebar to know which fields to render + their column type.
     */
    private function getFilterableFieldsMeta(Category $category): array
    {
        $meta = [];
        foreach (($category->form_fields ?? []) as $field) {
            $name = $field['name'] ?? null;
            if (!$name || !isset(self::FILTERABLE_COLUMNS[$name])) {
                continue;
            }
            $meta[] = [
                'name' => $name,
                'label' => $field['label'] ?? $name,
                'type' => $field['type'] ?? 'text',
                'column_type' => self::FILTERABLE_COLUMNS[$name],
                'options' => $field['options'] ?? null,
                'source' => $field['source'] ?? null,
                'placeholder' => $field['placeholder'] ?? null,
            ];
        }
        return $meta;
    }

    /**
     * Load options for `source`-based fields (car_makes, car_models, mobile_brands, locations).
     * Only loads sources actually used by this category to keep the payload small.
     */
    private function loadFieldSources(Category $category): array
    {
        $sources = [];
        $needed = [];

        foreach (($category->form_fields ?? []) as $field) {
            if (!empty($field['source'])) {
                $needed[$field['source']] = true;
            }
        }

        if (isset($needed['car_makes'])) {
            $sources['car_makes'] = CarMake::orderBy('name')->get(['id', 'name']);
        }
        if (isset($needed['car_models'])) {
            $sources['car_models'] = CarModel::orderBy('name')
                ->get(['id', 'name', 'make_id'])
                ->map(fn ($m) => ['id' => $m->id, 'name' => $m->name, 'car_make_id' => $m->make_id]);
        }
        if (isset($needed['mobile_brands'])) {
            $sources['mobile_brands'] = MobileBrand::orderBy('name')->get(['id', 'name']);
        }
        if (isset($needed['mobile_models'])) {
            $sources['mobile_models'] = MobileModel::orderBy('name')
                ->get(['id', 'name', 'brand_id'])
                ->map(fn ($m) => ['id' => $m->id, 'name' => $m->name, 'mobile_brand_id' => $m->brand_id]);
        }
        if (isset($needed['smart_watch_brands'])) {
            $sources['smart_watch_brands'] = SmartWatchBrand::orderBy('name')->get(['id', 'name']);
        }
        if (isset($needed['locations'])) {
            $sources['locations'] = Location::orderBy('name')->get(['id', 'name']);
        }

        return $sources;
    }

    private function getAllDescendantIds(int $parentId): array
    {
        $ids = [];
        $children = Category::where('parent_id', $parentId)
            ->where('is_active', true)
            ->pluck('id');

        foreach ($children as $childId) {
            $ids[] = $childId;
            $ids = array_merge($ids, $this->getAllDescendantIds($childId));
        }

        return $ids;
    }

    private function buildBreadcrumbs(Category $category): array
    {
        $breadcrumbs = [];
        $current = $category;

        while ($current) {
            array_unshift($breadcrumbs, [
                'name' => $current->name,
                'slug' => $current->slug,
                'href' => route('category.show', $current->slug),
            ]);
            $current = $current->parent;
        }

        array_unshift($breadcrumbs, [
            'name' => 'Home',
            'slug' => '',
            'href' => route('home'),
        ]);

        return $breadcrumbs;
    }
}
