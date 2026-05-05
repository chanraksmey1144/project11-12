@extends('layouts.admin')
@section('title', 'Menu Categories')

@section('content')
@php
    $isEditing = isset($editingCategory) && $editingCategory;
@endphp

<div class="max-w-[1400px] mx-auto px-4 py-8">
    
    {{-- Page Header --}}
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-orange-500 mb-2">
            <i class="fas fa-folder-tree"></i>
            <span>Architecture</span>
        </nav>
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Menu Categories</h1>
        <p class="text-gray-500 mt-1">Define the structure of your menu and control display priority.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Left Column: Entry Form --}}
        <div class="lg:col-span-4 sticky top-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                    <h2 class="text-lg font-black text-gray-800 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-orange-500 text-white flex items-center justify-center text-xs">
                            <i class="fas {{ $isEditing ? 'fa-edit' : 'fa-plus' }}"></i>
                        </span>
                        {{ $isEditing ? 'Edit Category' : 'New Category' }}
                    </h2>
                </div>
                
                <form action="{{ $isEditing ? route('admin.categories.update', $editingCategory) : route('admin.categories.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @if($isEditing)
                        @method('PUT')
                    @endif

                    <div>
                        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Internal Name</label>
                        <input type="text" name="name" value="{{ old('name', $isEditing ? $editingCategory->name : '') }}" placeholder="e.g., Signature Cocktails" required 
                               class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-medium text-gray-900">
                        @error('name') <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Display Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $isEditing ? $editingCategory->sort_order : 0) }}" min="0" 
                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-bold text-gray-900 text-center">
                            @error('sort_order') <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex flex-col justify-end pb-1">
                            <label class="relative inline-flex items-center cursor-pointer group">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" @checked((bool) old('is_active', $isEditing ? $editingCategory->is_active : true))>
                                <div class="w-12 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:rounded-full after:h-[19px] after:w-[19px] after:transition-all peer-checked:bg-emerald-500 shadow-inner"></div>
                                <span class="ml-3 text-xs font-black text-gray-400 uppercase group-hover:text-gray-700 transition-colors">Visible</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-gray-200 active:scale-95">
                        {{ $isEditing ? 'Update Category' : 'Create Category' }}
                    </button>

                    @if($isEditing)
                        <a href="{{ route('admin.categories.index') }}" class="block text-center text-xs font-black uppercase tracking-widest text-gray-400 hover:text-gray-900 transition-colors">
                            Cancel Edit
                        </a>
                    @endif
                </form>
            </div>
            
            {{-- Analytics Widget --}}
            <div class="mt-6 p-6 bg-gradient-to-br from-blue-600 to-blue-700 rounded-3xl text-white shadow-xl shadow-blue-100">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-chart-pie text-blue-200"></i>
                    <span class="text-[10px] font-black uppercase tracking-widest opacity-70">Inventory Snap</span>
                </div>
                <p class="text-3xl font-black">{{ $categories->count() }}</p>
                <p class="text-xs font-bold opacity-80 uppercase tracking-wider">Active Categories</p>
            </div>
        </div>

        {{-- Right Column: List View --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-widest">
                                <th class="px-6 py-5 w-20 text-center">Rank</th>
                                <th class="px-6 py-5">Category Name</th>
                                <th class="px-6 py-5 text-center">Load Factor</th>
                                <th class="px-6 py-5 text-center">Status</th>
                                <th class="px-6 py-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($categories as $category)
                            <tr class="group hover:bg-orange-50/20 transition-all {{ $isEditing && $editingCategory->is($category) ? 'bg-orange-50/60' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-900 font-black text-xs border border-gray-100 group-hover:border-orange-200 group-hover:bg-white transition-all">
                                            #{{ $category->sort_order }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-black text-gray-900 group-hover:text-orange-600 transition-colors uppercase tracking-tight">{{ $category->name }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold tracking-widest">SLUG: {{ $category->slug ?? 'n/a' }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex flex-col">
                                        <span class="text-sm font-black text-gray-800">{{ $category->menu_items_count ?? 0 }}</span>
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">Products</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center">
                                        @if($category->is_active)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                                                Public
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-50 text-gray-400 text-[10px] font-black uppercase tracking-widest border border-gray-100">
                                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-2 animate-pulse"></span>
                                                Hidden
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-1 ">
                                        <a href="{{ route('admin.categories.index', ['edit' => $category->id]) }}" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-xl transition-all">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" 
                                              onsubmit="return confirm('Deleting this category will disconnect items. Continue?')">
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
                                <td colspan="5" class="px-6 py-24 text-center">
                                    <div class="max-w-xs mx-auto opacity-20">
                                        <i class="fas fa-folder-open text-6xl mb-4"></i>
                                        <p class="font-black uppercase tracking-widest">System Empty</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-6 flex items-start gap-3 p-4 bg-orange-50/50 rounded-2xl border border-orange-100/50">
                <i class="fas fa-lightbulb text-orange-400 mt-0.5"></i>
                <p class="text-[11px] text-orange-700/80 font-bold leading-relaxed">
                    <span class="uppercase">Efficiency Tip:</span> Use the sort order to place high-margin categories (like Appetizers or Specials) at the top of the customer's view to increase average order value.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
