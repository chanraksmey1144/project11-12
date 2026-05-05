<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // withCount is efficient for the 'Load Factor' column we built
        $categories = Category::withCount('menuItems')
            ->orderBy('sort_order')
            ->get();

        if ($this->wantsJsonResponse($request)) {
            return CategoryResource::collection($categories);
        }

        // Optional: If you want to handle editing on the same page
        $editingCategory = null;
        if ($request->has('edit')) {
            $editingCategory = Category::find($request->edit);
        }

        return view('admin.category', compact('categories', 'editingCategory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['slug'] ?? $validated['name']),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Category created successfully.',
                'data' => new CategoryResource($category),
            ], 201);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'New category launched successfully!');
    }

    public function show(Category $category)
    {
        $category->loadCount('menuItems');

        return response()->json([
            'data' => new CategoryResource($category),
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id,
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['slug'] ?? $validated['name'], $category->id),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Category updated successfully.',
                'data' => new CategoryResource($category),
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, Category $category)
    {
        // UX Protection: Prevent deleting categories that have items
        if ($category->menuItems()->exists()) {
            if ($this->wantsJsonResponse($request)) {
                return response()->json([
                    'message' => 'Cannot delete a category that still has menu items.',
                ], 409);
            }

            return back()->with('error', 'Cannot delete! Move items to another category first.');
        }

        $category->delete();

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Category deleted successfully.',
            ]);
        }

        return back()->with('success', 'Category archived.');
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'category';
        $slug = $baseSlug;
        $suffix = 1;

        while (Category::query()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function wantsJsonResponse(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }
}
