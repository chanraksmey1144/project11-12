@extends('layouts.app')
@section('title', 'Track Order #' . $order->order_number)

@section('content')
{{-- Smooth Auto-Refresh Meta (Optional, prevents JS failure) --}}
<meta http-equiv="refresh" content="30">

<div class="bg-[#fafafa] min-h-screen py-8 md:py-12" x-data="{ openSummary: false }">
    <div class="max-w-3xl mx-auto px-4">
        
        {{-- Top Navigation & Stats --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div class="space-y-1">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center text-xs font-black uppercase tracking-widest text-gray-400 hover:text-orange-500 transition-colors mb-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    Back to History
                </a>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Track Order</h1>
                <p class="text-gray-500">Order <span class="font-bold text-gray-900">#{{ $order->order_number }}</span> • Placed {{ $order->created_at->diffForHumans() }}</p>
            </div>

            {{-- Live Badge & ETA --}}
            <div class="flex items-center gap-3 bg-white p-2 pr-6 rounded-2xl shadow-sm border border-gray-100 w-fit">
                <div class="relative flex h-12 w-12">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-xl bg-green-400 opacity-20"></span>
                    <div class="relative flex items-center justify-center rounded-xl bg-green-50 h-12 w-12 text-green-600">
                        <i class="fas fa-clock text-lg"></i>
                    </div>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 leading-none">Estimated ETA</p>
                    <p class="text-lg font-black text-gray-900">15-20 Mins</p>
                </div>
            </div>
        </div>

        {{-- Main Tracker Visual --}}
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-200/40 border border-gray-50 overflow-hidden mb-8">
            
            {{-- Hero Visual Area --}}
            <div class="relative p-10 md:p-16 text-center overflow-hidden">
                {{-- Decorative background shapes --}}
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-orange-50 rounded-full blur-3xl opacity-60"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-60"></div>

                <div class="relative z-10">
                    @if($order->status === 'pending')
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-orange-50 rounded-[2rem] mb-6 animate-pulse">
                            <span class="text-5xl">⏳</span>
                        </div>
                        <h2 class="text-3xl font-black text-gray-900">Waiting for Restaurant</h2>
                        <p class="text-gray-500 mt-2 font-medium max-w-xs mx-auto">Hang tight! We're sending your order to the kitchen now.</p>
                    @elseif($order->status === 'preparing')
                        <div class="relative inline-block mb-6">
                            <div class="absolute inset-0 animate-spin-slow bg-gradient-to-tr from-orange-200 to-transparent rounded-full opacity-30"></div>
                            <div class="relative w-24 h-24 bg-white shadow-xl rounded-[2rem] flex items-center justify-center text-5xl">
                                👨‍🍳
                            </div>
                        </div>
                        <h2 class="text-3xl font-black text-gray-900 italic">Chef is Cooking!</h2>
                        <p class="text-gray-500 mt-2 font-medium">Your food is being prepared with fresh ingredients.</p>
                    @elseif($order->status === 'ready')
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-green-50 rounded-[2rem] mb-6 animate-bounce shadow-lg shadow-green-100">
                            <span class="text-5xl">🛍️</span>
                        </div>
                        <h2 class="text-3xl font-black text-green-600 tracking-tight">It's Ready!</h2>
                        <p class="text-gray-500 mt-2 font-medium">Your order is packaged and waiting for you.</p>
                    @endif
                </div>
            </div>

            {{-- New Luxury Progress Bar --}}
            <div class="px-6 md:px-12 pb-16">
                @php
                    $steps = [
                        ['id' => 'pending', 'label' => 'Sent', 'icon' => 'fa-paper-plane'],
                        ['id' => 'preparing', 'label' => 'Cooking', 'icon' => 'fa-utensils'],
                        ['id' => 'ready', 'label' => 'Ready', 'icon' => 'fa-box-open'],
                        ['id' => 'delivered', 'label' => 'Delivered', 'icon' => 'fa-check-circle']
                    ];
                    $currentIdx = collect($steps)->search(fn($s) => $s['id'] === $order->status) ?? 0;
                @endphp

                <div class="relative flex justify-between">
                    {{-- Progress Line --}}
                    <div class="absolute top-6 left-0 w-full h-[3px] bg-gray-100">
                        <div class="h-full bg-orange-500 transition-all duration-1000 ease-out shadow-[0_0_15px_rgba(249,115,22,0.4)]" 
                             style="width:' {{ ($currentIdx / (count($steps) - 1)) * 100 }}%'">
                        </div>
                    </div>

                    @foreach($steps as $index => $step)
                        @php
                            $isCompleted = $index < $currentIdx;
                            $isActive = $index === $currentIdx;
                        @endphp
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-500 border-4 border-white
                                {{ $isCompleted ? 'bg-orange-500 text-white' : ($isActive ? 'bg-white border-orange-500 text-orange-500 shadow-xl' : 'bg-gray-100 text-gray-300') }}">
                                <i class="fas {{ $step['icon'] }} {{ $isActive ? 'animate-pulse' : '' }}"></i>
                            </div>
                            <span class="mt-4 text-[10px] font-black uppercase tracking-tighter {{ $isActive ? 'text-gray-900' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Summary Accordion Upgraded --}}
            <div class="bg-gray-50/50">
                <button @click="openSummary = !openSummary" class="w-full py-5 px-8 flex items-center justify-between group">
                    <div class="flex items-center gap-3">
                        <div class="flex -space-x-3">
                            @foreach($order->items->take(3) as $item)
                                <img class="w-8 h-8 rounded-full ring-2 ring-white object-cover" src="{{ $item->menuItem->image_url }}">
                            @endforeach
                        </div>
                        <span class="font-bold text-gray-600 text-sm group-hover:text-gray-900 transition-colors">View Order Summary</span>
                    </div>
                    <i class="fas text-gray-400 group-hover:text-orange-500 transition-all" :class="openSummary ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                
                <div x-show="openSummary" x-collapse>
                    <div class="px-8 pb-8 space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center bg-white p-3 rounded-2xl border border-gray-100">
                                <div class="flex items-center gap-4">
                                    <span class="text-xs font-black text-orange-500 bg-orange-50 w-8 h-8 flex items-center justify-center rounded-lg">{{ $item->quantity }}x</span>
                                    <span class="font-bold text-gray-800 text-sm">{{ $item->menuItem->name }}</span>
                                </div>
                                <span class="font-bold text-gray-900">${{ number_format($item->total_price, 2) }}</span>
                            </div>
                        @endforeach
                        <div class="pt-4 flex justify-between items-center px-2">
                            <span class="font-black text-gray-900">Grand Total</span>
                            <span class="text-2xl font-black text-orange-500 tracking-tight">${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dynamic Footer Actions --}}
        <div class="grid grid-cols-2 gap-4">
            <a href="tel:123456789" class="bg-white p-5 rounded-[2rem] border border-gray-100 flex items-center gap-4 hover:shadow-xl hover:shadow-gray-200 transition-all active:scale-95 group">
                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-xl group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="hidden sm:block">
                    <p class="text-[10px] font-black uppercase text-gray-400">In a rush?</p>
                    <p class="font-black text-gray-800">Call Us</p>
                </div>
            </a>

            <button class="bg-white p-5 rounded-[2rem] border border-gray-100 flex items-center gap-4 hover:shadow-xl hover:shadow-gray-200 transition-all active:scale-95 group text-left">
                <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center text-xl group-hover:bg-purple-500 group-hover:text-white transition-colors">
                    <i class="fas fa-share-nodes"></i>
                </div>
                <div class="hidden sm:block">
                    <p class="text-[10px] font-black uppercase text-gray-400">Share ETA</p>
                    <p class="font-black text-gray-800">Split Bill</p>
                </div>
            </button>
        </div>

        {{-- Anxiety Reducer Tip --}}
        <div class="mt-8 bg-orange-600 rounded-[2rem] p-6 text-white relative overflow-hidden">
            <div class="relative z-10 flex items-center gap-6">
                <span class="text-4xl">💡</span>
                <div>
                    <h4 class="font-black italic text-lg tracking-tight leading-none mb-1">While you wait...</h4>
                    <p class="text-orange-100 text-sm font-medium">Did you know we use 100% organic tomatoes in our secret sauce?</p>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 text-white opacity-10 text-8xl rotate-12">
                <i class="fas fa-pizza-slice"></i>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 8s linear infinite;
    }
    /* Hide scrollbar but keep functionality */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection