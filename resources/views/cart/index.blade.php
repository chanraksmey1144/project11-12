@extends('layouts.app')
@section('title', 'Your Culinary Selection')

@section('content')
<div class="bg-[#fcfcfd] min-h-screen py-16 lg:py-24">
    <div class="max-w-6xl mx-auto px-6">
        
        {{-- Header: Minimal & Clean --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter">Your Basket</h1>
                <p class="text-slate-500 font-medium mt-2">Review your selection before we fire up the kitchen.</p>
            </div>
            <a href="{{ route('menu.index') }}" class="group flex items-center gap-3 text-sm font-black uppercase tracking-widest text-slate-400 hover:text-orange-500 transition-colors">
                <i class="fas fa-chevron-left text-[10px] group-hover:-translate-x-1 transition-transform"></i>
                Back to Menu
            </a>
        </div>

        @if(empty($cart) || count($cart) === 0)
            {{-- Empty State: High-End Minimalist --}}
            <div class="bg-white rounded-[3rem] p-20 text-center border border-slate-100 shadow-sm">
                <div class="relative inline-block mb-8">
                    <div class="w-32 h-32 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto">
                        <i class="fas fa-shopping-basket text-5xl text-slate-200"></i>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-plus text-xs"></i>
                    </div>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-3">Your cart is empty</h2>
                <p class="text-slate-400 mb-10 max-w-xs mx-auto leading-relaxed">It looks like you haven't discovered your favorite dish yet.</p>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center bg-slate-900 text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-orange-500 transition-all shadow-xl shadow-slate-200">
                    Start Exploring
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                {{-- Items List (Left Side) --}}
                <div class="lg:col-span-8 space-y-6">
                    @foreach($cart as $id => $item)
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 flex flex-col sm:flex-row items-center gap-8 group hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-500">
                            
                            {{-- Image with Zoom Effect --}}
                            <div class="relative w-32 h-32 shrink-0">
                                <div class="absolute inset-0 bg-orange-500 rounded-[2rem] rotate-6 group-hover:rotate-0 transition-transform duration-500"></div>
                                <div class="relative w-full h-full rounded-[2rem] overflow-hidden bg-slate-100 border-4 border-white shadow-sm">
                                    <img src="{{ \App\Support\PublicMedia::url($item['image'] ?? null, 'images/placeholders/menu-item.svg') }}" 
                                         alt="{{ $item['name'] }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="flex-grow text-center sm:text-left">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">{{ $item['name'] }}</h3>
                                    <span class="text-xl font-black text-slate-900">
                                        ${{ number_format($item['unit_price'] * $item['quantity'], 2) }}
                                    </span>
                                </div>
                                <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">Price: ${{ number_format($item['unit_price'], 2) }}</p>
                                
                                <div class="flex items-center justify-center sm:justify-between">
                                    {{-- Quantity Toggle --}}
                                    <div class="inline-flex items-center bg-slate-50 border border-slate-100 rounded-2xl p-1.5 shadow-inner">
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ max(0, $item['quantity'] - 1) }}">
                                            <button class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 hover:text-orange-500 hover:shadow-sm transition-all shadow-sm">-</button>
                                        </form>
                                        <span class="px-5 font-black text-slate-900">{{ $item['quantity'] }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ min(20, $item['quantity'] + 1) }}">
                                            <button class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 hover:text-orange-500 hover:shadow-sm transition-all shadow-sm">+</button>
                                        </form>
                                    </div>

                                    <form action="{{ route('cart.remove') }}" method="POST" class="hidden sm:block">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                        <button class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300 hover:text-red-500 transition-colors flex items-center gap-2">
                                            <i class="fas fa-trash-alt text-xs"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Special Instructions Box --}}
                    <div class="mt-10 p-8 bg-orange-50/50 border-2 border-dashed border-orange-200 rounded-[2.5rem]">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fas fa-hat-chef text-orange-500"></i>
                            <h4 class="text-xs font-black uppercase tracking-widest text-orange-700">Chef's Note</h4>
                        </div>
                        <textarea placeholder="Any allergies or special requests? Let us know..." 
                                  class="w-full bg-white border-none rounded-2xl p-4 text-sm font-medium placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 min-h-[100px] outline-none transition-all shadow-sm"></textarea>
                    </div>
                </div>

                {{-- Order Summary Sidebar --}}
                <div class="lg:col-span-4 lg:sticky lg:top-10">
                    <div class="bg-slate-900 text-white p-10 rounded-[3.5rem] shadow-2xl shadow-slate-300 relative overflow-hidden">
                        {{-- Background Decoration --}}
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500 rounded-full blur-3xl opacity-20"></div>
                        
                        <h2 class="text-2xl font-black mb-8 tracking-tight">Order Totals</h2>
                        
                        <div class="space-y-5 mb-10">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">Subtotal</span>
                                <span class="font-black text-lg">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">Tax (GST)</span>
                                <span class="font-black text-lg">${{ number_format($tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">Delivery</span>
                                <span class="font-black text-emerald-400 uppercase text-[10px]">Free</span>
                            </div>
                            <div class="pt-6 border-t border-slate-800 flex justify-between items-end">
                                <span class="text-lg font-bold">Total</span>
                                <div class="text-right">
                                    <span class="block text-4xl font-black text-orange-500 tracking-tighter">${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <a href="{{ route('orders.checkout') }}" class="group relative flex items-center justify-center w-full bg-orange-500 hover:bg-orange-600 text-white py-6 rounded-[2rem] font-black uppercase tracking-widest text-sm transition-all shadow-xl shadow-orange-900/20 overflow-hidden active:scale-95">
                                <span class="relative z-10 flex items-center gap-2">
                                    Proceed to Checkout
                                    <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </a>
                            <div class="flex items-center justify-center gap-4 pt-2 opacity-50">
                                <i class="fab fa-cc-visa text-xl"></i>
                                <i class="fab fa-cc-mastercard text-xl"></i>
                                <i class="fab fa-cc-apple-pay text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Promotion Box --}}
                    <div class="mt-6 p-6 bg-white border border-slate-100 rounded-[2rem] flex items-center justify-between group cursor-pointer hover:border-orange-200 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-orange-500 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                                <i class="fas fa-tag text-sm"></i>
                            </div>
                            <span class="text-xs font-black uppercase tracking-widest text-slate-500">Apply Promo Code</span>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
                    </div>
                </div>

            </div>
        @endif
    </div>
</div>
@endsection
