@extends('layouts.app')
@section('title', $menuItem->name)

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    {{-- Breadcrumb Navigation --}}
    <div class="max-w-7xl mx-auto px-4 py-6">
        <nav class="flex items-center gap-2 text-sm font-bold uppercase tracking-widest">
            <a href="{{ route('menu.index') }}" class="text-gray-400 hover:text-orange-500 transition">Menu</a>
            <i class="fas fa-chevron-right text-[10px] text-gray-300"></i>
            <span class="text-gray-900">{{ $menuItem->category?->name ?? 'Menu Item' }}</span>
        </nav>
    </div>

    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-200/50 overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                {{-- Left Side: High-Res Image --}}
                <div class="relative h-[400px] lg:h-auto overflow-hidden group">
                    <img src="{{ $menuItem->image_url }}" 
                         alt="{{ $menuItem->name }}" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    
                    {{-- Floating Badges --}}
                    <div class="absolute top-8 left-8 flex flex-col gap-3">
                        <span class="bg-white/90 backdrop-blur-md text-gray-900 px-4 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl">
                            <i class="fas fa-leaf text-emerald-500 mr-2"></i> Organic
                        </span>
                        @if($menuItem->is_featured)
                        <span class="bg-orange-500 text-white px-4 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-orange-200">
                            <i class="fas fa-fire mr-2"></i> Popular
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Right Side: Content & Ordering --}}
                <div class="p-8 lg:p-16 flex flex-col justify-center">
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-orange-500 font-black text-xs uppercase tracking-[0.3em]">{{ $menuItem->category?->name ?? 'Uncategorized' }}</span>
                            <div class="flex text-amber-400 text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="text-gray-400 ml-2 font-bold text-xs">(4.8)</span>
                            </div>
                        </div>
                        
                        <h1 class="text-4xl lg:text-5xl font-black text-gray-900 tracking-tighter mb-6 leading-tight">
                            {{ $menuItem->name }}
                        </h1>
                        
                        <p class="text-gray-500 text-lg font-medium leading-relaxed mb-8">
                            {{ $menuItem->description }}
                        </p>

                        <div class="flex items-center gap-8">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Price</p>
                                <span class="text-4xl font-black text-gray-900 tracking-tighter" id="base-price" data-price="{{ $menuItem->price }}">
                                    ${{ number_format($menuItem->price, 2) }}
                                </span>
                            </div>
                            <div class="h-12 w-px bg-gray-100"></div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Time</p>
                                <span class="flex items-center font-bold text-gray-700">
                                    <i class="fas fa-clock text-orange-500 mr-2"></i> {{ $menuItem->preparation_time }} MINS
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-8 pt-8 border-t border-gray-50">
                        @csrf
                        <input type="hidden" name="menu_item_id" value="{{ $menuItem->id }}">

                        <div class="flex flex-wrap items-end gap-6">
                            <div class="flex-1 min-w-[150px]">
                                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-wider mb-3">Quantity</label>
                                <div class="flex items-center bg-gray-50 rounded-2xl p-2 w-max border border-gray-100">
                                    <button type="button" onclick="updateQty(-1)" class="w-12 h-12 rounded-xl flex items-center justify-center hover:bg-white hover:shadow-sm transition-all">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>
                                    <input type="number" name="quantity" id="qty" value="1" min="1" max="20" readonly 
                                        class="w-16 text-center bg-transparent border-none font-black text-xl text-gray-900 focus:ring-0">
                                    <button type="button" onclick="updateQty(1)" class="w-12 h-12 rounded-xl flex items-center justify-center hover:bg-white hover:shadow-sm transition-all">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="block text-[11px] font-black text-gray-400 uppercase tracking-wider">Special Requests</label>
                            <textarea name="special_instructions" rows="2" 
                                placeholder="E.g. No onions, extra spicy, etc." 
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 transition-all font-medium italic"></textarea>
                        </div>

                        <button type="submit" class="group relative w-full bg-gray-900 text-white py-6 rounded-[2rem] font-black text-xl hover:bg-orange-600 transition-all duration-300 shadow-xl shadow-gray-200 overflow-hidden">
                            <span class="relative z-10 flex items-center justify-center gap-4">
                                Add to Cart — <span id="total-price">${{ number_format($menuItem->price, 2) }}</span>
                                <i class="fas fa-arrow-right text-sm transition-transform group-hover:translate-x-2"></i>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Related Items Section --}}
        @if($relatedItems->isNotEmpty())
            <div class="mt-24">
                <div class="flex items-center gap-6 mb-10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight whitespace-nowrap">You Might Also Like</h2>
                    <div class="h-px bg-gray-200 w-full"></div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($relatedItems as $item)
                        <a href="{{ route('menu.show', $item) }}" class="group">
                            <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-50">
                                <div class="h-48 overflow-hidden">
                                    <img src="{{ $item->image_url }}" 
                                         alt="{{ $item->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                </div>
                                <div class="p-6">
                                    <h3 class="font-black text-gray-900 mb-1 group-hover:text-orange-500 transition-colors">{{ $item->name }}</h3>
                                    <p class="text-orange-600 font-black text-lg tracking-tighter">${{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function updateQty(change) {
        const input = document.getElementById('qty');
        const totalPriceEl = document.getElementById('total-price');
        const basePrice = parseFloat(document.getElementById('base-price').dataset.price);
        
        let val = parseInt(input.value) + change;
        if (val >= 1 && val <= 20) {
            input.value = val;
            // Update the price inside the button dynamically
            const newTotal = (basePrice * val).toFixed(2);
            totalPriceEl.innerText = '$' + newTotal;
        }
    }
</script>
@endpush
@endsection
