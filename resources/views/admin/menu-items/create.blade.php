@extends('layouts.admin')
@section('title', 'Add Menu Item')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Breadcrumbs / Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Create New Menu Item</h1>
            <p class="text-sm text-gray-500">Add a new dish or drink to your digital menu.</p>
        </div>
        <a href="{{ route('admin.menu-items.index') }}" class="flex items-center text-sm font-medium text-gray-600 hover:text-orange-500 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to List
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.menu-items.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8 space-y-8"
              x-data="imagePreview()">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Left Column: Details --}}
                <div class="space-y-6">
                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Item Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Spicy Pepperoni Pizza" required 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all outline-none @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Category <span class="text-red-400">*</span></label>
                        <select name="category_id" required 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all outline-none appearance-none @error('category_id') border-red-500 @enderror">
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Choose a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Price & Prep Time --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Price ($) <span class="text-red-400">*</span></label>
                            <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" placeholder="0.00" required 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Prep Time <span class="text-xs text-gray-400 font-normal">(min)</span></label>
                            <input type="number" name="preparation_time" value="{{ old('preparation_time', 15) }}" min="1" 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none">
                        </div>
                    </div>
                </div>

                {{-- Right Column: Image & Description --}}
                <div class="space-y-6">
                    {{-- Image Upload with Preview --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Display Image</label>
                        <div class="relative group">
                            <div class="w-full h-48 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center overflow-hidden bg-gray-50 group-hover:border-orange-400 transition-colors">
                                <template x-if="!imageUrl">
                                    <div class="text-center">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                    </div>
                                </template>
                                <template x-if="imageUrl">
                                    <img :src="imageUrl" class="object-cover w-full h-full">
                                </template>
                                <input type="file" name="image" @change="fileChosen" accept="image/*" 
                                    class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                            <template x-if="imageUrl">
                                <button type="button" @click="imageUrl = null" class="absolute top-2 right-2 bg-red-500 text-white p-1.5 rounded-full hover:bg-red-600 shadow-sm">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </template>
                        </div>
                        @error('image') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Short Description</label>
                        <textarea name="description" rows="3" placeholder="Describe the ingredients or flavor profile..." 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none resize-none">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Bottom Section: Flags & Submit --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex gap-8">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-500"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Available</span>
                    </label>

                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Featured</span>
                    </label>
                </div>

                <button type="submit" class="inline-flex justify-center items-center px-8 py-3 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 focus:ring-4 focus:ring-orange-500/30 transition-all active:scale-95 shadow-lg shadow-orange-500/20">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Create Menu Item
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Logic for Image Preview --}}
<script>
    function imagePreview() {
        return {
            imageUrl: null,
            fileChosen(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => {
                    this.imageUrl = reader.result;
                };
            }
        }
    }
</script>
@endsection