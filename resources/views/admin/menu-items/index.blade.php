@extends('layouts.admin')
@section('title', 'Menu Management')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8">
    
    {{-- Header Section: Strategic Actions --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-orange-500 mb-2">
                <i class="fas fa-layer-group"></i>
                <span>Inventory Control</span>
            </nav>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Menu Inventory</h1>
            <p class="text-gray-500 mt-1">Update pricing, toggle stock, and curate your featured dishes.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="hidden lg:flex flex-col items-end pr-4 border-r border-gray-200">
                <span class="text-xs font-bold text-gray-400 uppercase">Live Menu</span>
                <span class="text-xl font-black text-gray-900">{{ $menuItems->total() }} <span class="text-sm font-medium text-gray-500">Items</span></span>
            </div>
            <a href="{{ route('admin.menu-items.create') }}" 
               class="bg-gray-900 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-600 transition-all shadow-xl shadow-gray-200 flex items-center gap-3 active:scale-95">
                <i class="fas fa-plus"></i>
                <span>Add New Item</span>
            </a>
        </div>
    </div>

    {{-- Filter & Search Toolbar --}}
    <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-wrap gap-3 items-center mb-6">
        <form action="{{ route('admin.menu-items.index') }}" method="GET" class="flex-1 min-w-[300px] relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Search dishes, ingredients, or IDs..." 
                   class="w-full pl-12 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 transition-all text-sm font-medium">
        </form>
        
        <div class="flex items-center gap-2">
            <select name="filter_category" class="bg-gray-50 border-none rounded-xl px-4 py-3 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-orange-500 cursor-pointer">
                <option value="">All Categories</option>
                <option value="1">Appetizers</option>
                <option value="2">Main Courses</option>
                <option value="3">Desserts</option> 
            </select>
            
            <button class="bg-gray-50 text-gray-400 hover:text-orange-500 p-3 rounded-xl transition-colors">
                <i class="fas fa-sliders-h"></i>
            </button>
        </div>
    </div>

    {{-- Menu Grid/Table --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest">Dish Information</th>
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Category</th>
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Pricing</th>
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Prep Time</th>
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Availability</th>
                        <th class="px-6 py-5 text-[11px] font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($menuItems as $menuItem)
                    <tr class="group hover:bg-orange-50/20 transition-all">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <img src="{{ $menuItem->image_url }}" 
                                         class="w-16 h-16 rounded-2xl object-cover shadow-sm border-2 border-white group-hover:scale-105 transition-transform">
                                    @if($menuItem->is_featured)
                                        <div class="absolute -top-2 -right-2 bg-amber-400 text-white text-[10px] w-6 h-6 flex items-center justify-center rounded-full border-2 border-white shadow-sm" title="Featured Dish">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-gray-900 group-hover:text-orange-600 transition-colors">{{ $menuItem->name }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 italic line-clamp-1 max-w-[220px]">{{ $menuItem->description ?? 'No description provided.' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-tighter">
                                {{ $menuItem->category?->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-lg font-black text-gray-900">${{ number_format($menuItem->price, 2) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-sm font-black text-gray-700 flex items-center gap-1">
                                    <i class="far fa-clock text-gray-300"></i> {{ $menuItem->preparation_time }}
                                </span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Mins</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.menu-items.toggle', $menuItem) }}" method="POST" class="flex justify-center">
                                @csrf @method('PATCH')
                                <button type="submit" 
                                        class="flex items-center gap-2 px-4 py-2 rounded-xl transition-all font-black text-[10px] uppercase tracking-widest border
                                        {{ $menuItem->is_available 
                                            ? 'bg-emerald-50 text-emerald-600 border-emerald-100 hover:bg-emerald-100' 
                                            : 'bg-rose-50 text-rose-600 border-rose-100 hover:bg-rose-100' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $menuItem->is_available ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                                    {{ $menuItem->is_available ? 'In Stock' : 'Out of Stock' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end items-center gap-1">
                                <a href="{{ route('admin.menu-items.edit', $menuItem) }}" 
                                   class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-xl transition-all">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.menu-items.destroy', $menuItem) }}" method="POST" 
                                      onsubmit="return confirm('Archive this dish? It will be removed from the public menu.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-32 text-center">
                            <div class="max-w-sm mx-auto">
                                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-utensils text-4xl text-gray-200"></i>
                                </div>
                                <h3 class="text-xl font-black text-gray-900">Your kitchen is empty</h3>
                                <p class="text-gray-500 mt-2">Start building your menu by adding your first signature dish.</p>
                                <a href="{{ route('admin.menu-items.create') }}" class="mt-6 inline-block bg-orange-500 text-white px-8 py-3 rounded-2xl font-bold shadow-lg shadow-orange-200 hover:bg-orange-600 transition-all">
                                    Create First Item
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($menuItems->hasPages())
            <div class="px-6 py-6 bg-gray-50/50 border-t border-gray-100">
                {{ $menuItems->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
