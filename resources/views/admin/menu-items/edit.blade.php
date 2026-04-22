@extends('layouts.admin')
@section('title', 'Edit: ' . $menuItem->name)

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header & Actions --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <nav class="flex text-sm text-gray-500 mb-2">
                <a href="{{ route('admin.menu-items.index') }}" class="hover:text-orange-500">Menu</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800 font-medium">Edit Item</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-800">Edit: <span class="text-orange-500">{{ $menuItem->name }}</span></h1>
        </div>
        
        <div class="flex items-center gap-3">
             <a href="{{ route('admin.menu-items.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                Cancel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.menu-items.update', $menuItem) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8 space-y-8"
              x-data="editMenuHandler()">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                {{-- Left Side: Main Info (8 cols) --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Name --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Item Name *</label>
                            <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" required 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all outline-none @error('name') border-red-500 @enderror">
                            @error('name') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        {{-- Category --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Category *</label>
                            <select name="category_id" required 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all outline-none appearance-none">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $menuItem->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Price --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Price ($) *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-gray-400">$</span>
                                <input type="number" name="price" value="{{ old('price', $menuItem->price) }}" step="0.01" min="0" required 
                                    class="w-full pl-8 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4" 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none resize-none text-gray-600">{{ old('description', $menuItem->description) }}</textarea>
                    </div>

                    {{-- Metadata Grid --}}
                    <div class="grid grid-cols-2 gap-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                         <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Prep Time (min)</label>
                            <input type="number" name="preparation_time" value="{{ old('preparation_time', $menuItem->preparation_time) }}" min="1" 
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-orange-500 outline-none">
                        </div>
                        <div class="flex flex-col justify-center gap-2">
                             <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_available" value="1" class="sr-only peer" {{ $menuItem->is_available ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-orange-500"></div>
                                <span class="ml-3 text-sm font-medium text-gray-700">Available for Order</span>
                            </label>
                             <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" class="sr-only peer" {{ $menuItem->is_featured ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-500"></div>
                                <span class="ml-3 text-sm font-medium text-gray-700">Feature on Home</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Right Side: Image Management (4 cols) --}}
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-4">Item Image</label>
                        <div class="relative group h-64 w-full">
                            {{-- Current or Preview Image --}}
                            <div class="w-full h-full border-2 border-dashed border-gray-200 rounded-3xl overflow-hidden bg-gray-50 flex items-center justify-center transition-all group-hover:border-orange-300">
                                <template x-if="!imagePreview">
                                    @if($menuItem->image)
                                        <img src="{{ $menuItem->image_url }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-center text-gray-400">
                                            <i class="fas fa-image text-4xl mb-2"></i>
                                            <p class="text-xs">No image uploaded</p>
                                        </div>
                                    @endif
                                </template>
                                <template x-if="imagePreview">
                                    <img :src="imagePreview" class="w-full h-full object-cover">
                                </template>

                                {{-- Upload Overlay --}}
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="text-white text-sm font-medium bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/30">Change Image</span>
                                </div>
                                <input type="file" name="image" @change="handleFile" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-center text-gray-400">Recommended size: 800x800px. Max: 2MB.</p>
                        @error('image') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tips/Help --}}
                    <div class="p-4 rounded-2xl bg-orange-50 border border-orange-100">
                        <h4 class="text-sm font-bold text-orange-800 mb-1 flex items-center">
                            <i class="fas fa-lightbulb mr-2 text-orange-400"></i> Editor's Tip
                        </h4>
                        <p class="text-xs text-orange-700 leading-relaxed">
                            Clear, well-lit photos of your food can increase orders by up to 30%. Focus on the main ingredients!
                        </p>
                    </div>
                </div>
            </div>

            {{-- Footer Button --}}
            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="w-full md:w-auto px-12 py-4 bg-orange-500 text-white font-bold rounded-2xl hover:bg-orange-600 focus:ring-4 focus:ring-orange-500/30 transition-all active:scale-95 shadow-xl shadow-orange-500/20 flex items-center justify-center">
                    <i class="fas fa-save mr-2"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editMenuHandler() {
        return {
            imagePreview: null,
            handleFile(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (e) => { this.imagePreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        }
    }
</script>
@endsection
