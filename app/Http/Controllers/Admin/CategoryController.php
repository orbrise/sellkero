<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Category::withCount('children')->with('parent:id,name');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        } else {
            $query->whereNull('parent_id');
        }

        $categories = $query->orderBy('sort_order')->orderBy('name')->paginate(20)->withQueryString();

        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories,
            'parentCategories' => $parentCategories,
            'filters' => $request->only(['search', 'parent_id']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create', [
            'categoryTree' => $this->buildCategoryTree(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $category,
            'categoryTree' => $this->buildCategoryTree($this->getDescendantIds($category)),
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $this->validateCategory($request, $category);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        if (!empty($validated['parent_id'])) {
            $forbidden = $this->getDescendantIds($category);
            $forbidden[] = $category->id;
            if (in_array((int) $validated['parent_id'], $forbidden, true)) {
                return back()->withErrors(['parent_id' => 'A category cannot be a child of itself or its descendants.']);
            }
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->count() > 0) {
            return back()->with('error', 'Cannot delete category with subcategories.');
        }

        if ($category->listings()->count() > 0) {
            return back()->with('error', 'Cannot delete category with listings.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    public function getSubcategories(Category $category)
    {
        return response()->json([
            'subcategories' => $category->children()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $slugRule = 'nullable|string|max:255|unique:categories,slug' . ($category ? ',' . $category->id : '');

        return $request->validate([
            'name' => 'required|string|max:255',
            'slug' => $slugRule,
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
            'form_fields' => 'nullable|array',
        ]);
    }

    /**
     * Build a flat list of categories with depth-based labels for a hierarchical <select>.
     * Optionally excludes given IDs (for edit — to prevent picking self/descendants).
     */
    private function buildCategoryTree(array $excludeIds = []): array
    {
        $all = Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'parent_id']);
        $byParent = $all->groupBy('parent_id');

        $result = [];
        $walk = function ($parentId, int $depth) use (&$walk, &$result, $byParent, $excludeIds) {
            $children = $byParent->get($parentId) ?? collect();
            foreach ($children as $cat) {
                if (in_array($cat->id, $excludeIds, true)) {
                    continue;
                }
                $result[] = [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'depth' => $depth,
                    'label' => str_repeat('— ', $depth) . $cat->name,
                ];
                $walk($cat->id, $depth + 1);
            }
        };
        $walk(null, 0);

        return $result;
    }

    /**
     * Recursively collect all descendant IDs of a category.
     */
    private function getDescendantIds(Category $category): array
    {
        $ids = [];
        $stack = [$category->id];
        while (!empty($stack)) {
            $current = array_pop($stack);
            $childIds = Category::where('parent_id', $current)->pluck('id')->all();
            foreach ($childIds as $childId) {
                $ids[] = $childId;
                $stack[] = $childId;
            }
        }
        return $ids;
    }
}
