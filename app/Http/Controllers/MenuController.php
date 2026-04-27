<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = MenuItem::query()
            ->publiclyVisible()
            ->with('category');

        if ($request->category) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $menuItems = $query->get()->groupBy('category_id');

        return view('menu.index', compact('categories', 'menuItems'));
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load('category');
        abort_unless($menuItem->isPubliclyVisible(), 404);

        $relatedItems = $menuItem->relatedItems(4);

        return view('menu.show', compact('menuItem', 'relatedItems'));
    }
}
