<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        $featuredItems = MenuItem::query()
            ->publiclyVisible()
            ->where('is_featured', true)
            ->with('category')
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount('availableItems')
            ->with([
                'availableItems' => fn ($query) => $query
                    ->select('id', 'category_id', 'name', 'image', 'is_featured')
                    ->orderByDesc('is_featured')
                    ->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->get();

        return view('Home', compact('featuredItems', 'categories'));
    }
}
