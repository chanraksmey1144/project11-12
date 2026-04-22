<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->get();

        $menuItems = MenuItem::query()
            ->with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->filter_category, function ($query, $category_id) {
                $query->where('category_id', $category_id);
            })
            ->latest()
            ->paginate(10);

        return view('admin.menu-items.index', compact('menuItems', 'categories'));
    }
}
