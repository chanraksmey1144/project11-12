<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::with('category')->latest();

        if ($this->wantsJsonResponse($request)) {
            $validated = $request->validate([
                'category_id' => 'nullable|integer|exists:categories,id',
                'available' => 'nullable|boolean',
                'featured' => 'nullable|boolean',
                'search' => 'nullable|string|max:255',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            if (! empty($validated['category_id'])) {
                $query->where('category_id', $validated['category_id']);
            }

            if ($request->has('available')) {
                $query->where('is_available', $request->boolean('available'));
            }

            if ($request->has('featured')) {
                $query->where('is_featured', $request->boolean('featured'));
            }

            if (! empty($validated['search'])) {
                $query->where(function ($menuItemQuery) use ($validated) {
                    $menuItemQuery
                        ->where('name', 'like', '%'.$validated['search'].'%')
                        ->orWhere('description', 'like', '%'.$validated['search'].'%');
                });
            }

            return MenuItemResource::collection($query->paginate($validated['per_page'] ?? 15));
        }

        $menuItems = $query->paginate(15);

        return view('admin.menu-items.index', compact('menuItems'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.menu-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:menu_items,slug',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'preparation_time' => 'nullable|integer|min:1',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?? $validated['name']);
        $validated['is_available'] = $request->boolean('is_available', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['preparation_time'] = $validated['preparation_time'] ?? 15;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menu-items', 'public');
        }

        $menuItem = MenuItem::create($validated)->load('category');

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Menu item created successfully.',
                'data' => new MenuItemResource($menuItem),
            ], 201);
        }

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item created successfully!');
    }

    public function edit(MenuItem $menuItem)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load('category');

        return response()->json([
            'data' => new MenuItemResource($menuItem),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:menu_items,slug,'.$menuItem->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'preparation_time' => 'nullable|integer|min:1',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?? $validated['name'], $menuItem->id);
        $validated['is_available'] = $request->boolean(
            'is_available',
            $this->wantsJsonResponse($request) ? $menuItem->is_available : false
        );
        $validated['is_featured'] = $request->boolean(
            'is_featured',
            $this->wantsJsonResponse($request) ? $menuItem->is_featured : false
        );
        $validated['preparation_time'] = $validated['preparation_time'] ?? 15;

        if ($request->hasFile('image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete($menuItem->image);
            }

            $validated['image'] = $request->file('image')->store('menu-items', 'public');
        }

        $menuItem->update($validated);
        $menuItem->load('category');

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Menu item updated successfully.',
                'data' => new MenuItemResource($menuItem),
            ]);
        }

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function destroy(Request $request, MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }

        $menuItem->delete();

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Menu item deleted successfully.',
            ]);
        }

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted successfully!');
    }

    public function toggleAvailability(Request $request, MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Availability updated.',
                'data' => new MenuItemResource($menuItem->fresh('category')),
            ]);
        }

        return back()->with('success', 'Availability updated!');
    }

    public function toggleFeatured(Request $request, MenuItem $menuItem)
    {
        $menuItem->update(['is_featured' => ! $menuItem->is_featured]);

        return response()->json([
            'message' => 'Featured status updated.',
            'data' => new MenuItemResource($menuItem->fresh('category')),
        ]);
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'menu-item';
        $slug = $baseSlug;
        $suffix = 1;

        while (MenuItem::query()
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
