<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\MenuItemResource;
use App\Http\Resources\TableResource;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Table;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function categories()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('availableItems')
            ->orderBy('sort_order')
            ->get();

        return CategoryResource::collection($categories);
    }

    public function menuItems(Request $request)
    {
        $validated = $request->validate([
            'category' => 'nullable|string|max:255',
            'search' => 'nullable|string|max:255',
            'featured' => 'nullable|boolean',
            'sort' => 'nullable|in:latest,price_asc,price_desc,name',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $query = MenuItem::query()
            ->with('category')
            ->where('is_available', true);

        if (! empty($validated['category'])) {
            $query->whereHas('category', function ($categoryQuery) use ($validated) {
                $categoryQuery->where('slug', $validated['category']);
            });
        }

        if (! empty($validated['search'])) {
            $query->where(function ($menuItemQuery) use ($validated) {
                $menuItemQuery
                    ->where('name', 'like', '%'.$validated['search'].'%')
                    ->orWhere('description', 'like', '%'.$validated['search'].'%');
            });
        }

        if ($request->has('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        match ($validated['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $menuItems = $query->paginate($validated['per_page'] ?? 12);

        return MenuItemResource::collection($menuItems);
    }

    public function showMenuItem(Request $request, MenuItem $menuItem)
    {
        abort_unless($menuItem->is_available, 404);

        $menuItem->load('category');

        $relatedItems = $menuItem->relatedItems(4);

        return response()->json([
            'data' => new MenuItemResource($menuItem),
            'related_items' => $relatedItems
                ->map(fn (MenuItem $item) => (new MenuItemResource($item))->toArray($request))
                ->values(),
        ]);
    }

    public function tables(Request $request)
    {
        $request->validate([
            'available_only' => 'nullable|boolean',
        ]);

        $query = Table::query()->orderBy('name');

        if ($request->boolean('available_only', true)) {
            $query->where('status', 'available');
        }

        return TableResource::collection($query->get());
    }
}
