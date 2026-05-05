<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Support\PublicMedia;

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

        // Load settings for home page
        $settings = Setting::pluck('value', 'key')->toArray();
        $homeHeroImageUrl = PublicMedia::url(
            $settings['home_hero_image'] ?? null,
            'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200&h=1400&fit=crop'
        );

        return view('Home', compact('featuredItems', 'categories', 'settings', 'homeHeroImageUrl'));
    }
}
