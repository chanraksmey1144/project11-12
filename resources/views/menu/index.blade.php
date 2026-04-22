@extends('layouts.app')
@section('title', 'Our Delicious Menu')

@section('content')
<div class="bg-gray-50 min-h-screen">
    {{-- High-Impact Header --}}
    <div class="relative bg-gray-900 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-30">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Menu Background">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-[0.3em] text-orange-400 uppercase bg-orange-400/10 rounded-full border border-orange-400/20">
                Fresh Ingredients Daily
            </span>
            <h1 class="text-5xl md:text-6xl font-black text-white mb-4 tracking-tighter">Our Menu</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto font-medium">From farm to table, explore our curated selection of seasonal flavors and signature classics.</p>
        </div>
    </div>

    {{-- Interactive Search & Sticky Filter Bar --}}
    <div class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center justify-between py-4 gap-4">
                {{-- Search --}}
                <div class="relative w-full lg:w-96">
                    <form action="{{ route('menu.index') }}" method="GET">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            placeholder="Craving something specific?" 
                            class="w-full pl-11 pr-4 py-3 bg-gray-100 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all text-sm font-medium">
                    </form>
                </div>

                {{-- Category Navigation --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-2 lg:pb-0 no-scrollbar w-full lg:w-auto">
                    <a href="{{ route('menu.index') }}" 
                        class="shrink-0 px-6 py-2.5 rounded-xl text-sm font-black transition-all {{ !request('category') ? 'bg-gray-900 text-white shadow-lg' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                        All
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}" 
                            class="shrink-0 px-6 py-2.5 rounded-xl text-sm font-black transition-all {{ request('category') == $category->slug ? 'bg-orange-500 text-white shadow-lg shadow-orange-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        {{-- Results Info --}}
        @if(request('search') || request('category'))
            <div class="mb-8 flex items-center justify-between">
                <p class="text-gray-500 font-medium">
                    Showing results for <span class="text-gray-900 font-black italic">"{{ request('search') ?? request('category') }}"</span>
                </p>
                <a href="{{ route('menu.index') }}" class="text-sm font-black text-orange-600 hover:underline">Clear Filters</a>
            </div>
        @endif

        {{-- Menu Items Grouped by Category --}}
        @forelse($menuItems as $categoryId => $items)
            @php $category = $categories->firstWhere('id', $categoryId); @endphp
            <div class="mb-20">
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ $category->name ?? 'Menu Items' }}</h2>
                    <div class="h-px bg-gray-200 flex-1"></div>
                    <span class="text-xs font-black text-gray-400 uppercase tracking-widest">{{ count($items) }} Items</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($items as $item)
                        <div class="group bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            {{-- Image Container --}}
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $item->image_url }}" 
                                    alt="{{ $item->name }}" 
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                
                                {{-- Badges --}}
                                <div class="absolute top-4 left-4 flex flex-col gap-2">
                                    @if($item->is_featured)
                                        <span class="bg-white/90 backdrop-blur-sm text-gray-900 text-[10px] font-black px-3 py-1.5 rounded-full shadow-sm uppercase tracking-tighter">
                                            <i class="fas fa-crown text-orange-500 mr-1"></i> Best Seller
                                        </span>
                                    @endif
                                </div>

                                {{-- Preparation Time Overlay --}}
                                <div class="absolute bottom-4 right-4 bg-gray-900/80 backdrop-blur-md text-white text-[10px] font-black px-3 py-1.5 rounded-lg">
                                    <i class="fas fa-clock mr-1 text-orange-400"></i> {{ $item->preparation_time }} MIN
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="font-black text-xl text-gray-900 leading-tight group-hover:text-orange-600 transition-colors">
                                        {{ $item->name }}
                                    </h3>
                                    <span class="text-xl font-black text-gray-900 tracking-tighter">${{ number_format($item->price, 2) }}</span>
                                </div>
                                
                                <p class="text-gray-500 text-sm mb-6 line-clamp-2 font-medium leading-relaxed">
                                    {{ $item->description }}
                                </p>

                                {{-- Action Bar --}}
                                <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                    
                                    <div class="flex items-center bg-gray-100 rounded-xl p-1">
                                        <button type="button" @click="$refs.qty.stepDown()" class="w-8 h-8 flex items-center justify-center hover:text-orange-600">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <input type="number" x-ref="qty" name="quantity" value="1" min="1" max="10" 
                                            class="w-8 bg-transparent border-none text-center text-sm font-black focus:ring-0 p-0 text-gray-800">
                                        <button type="button" @click="$refs.qty.stepUp()" class="w-8 h-8 flex items-center justify-center hover:text-orange-600">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>

                                    <button type="submit" class="flex-1 bg-gray-900 text-white py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-orange-500 transition-all shadow-md shadow-gray-200 active:scale-95">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-24 bg-white rounded-[3rem] border border-dashed border-gray-200">
                <div class="w-24 h-24 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-utensils text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">No flavors found</h3>
                <p class="text-gray-500 mt-2 font-medium">Try searching for something else or browse another category.</p>
                <a href="{{ route('menu.index') }}" class="inline-block mt-8 bg-gray-900 text-white px-8 py-3 rounded-xl font-black text-sm uppercase tracking-widest hover:bg-orange-500 transition-all">
                    Reset Menu
                </a>
            </div>
        @endforelse
    </div>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection
