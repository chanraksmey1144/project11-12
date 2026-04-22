@extends('layouts.app')
@section('title', 'Track Order #' . $order->order_number)

@section('content')
<div class="bg-gray-50 min-h-screen py-12" x-data="{ status: '{{ $order->status }}' }">
    <div class="max-w-3xl mx-auto px-4">
        
        {{-- Header & Quick Summary --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <nav class="flex mb-2 text-sm text-gray-500">
                    <a href="{{ route('menu.index') }}" class="hover:text-orange-500">Menu</a>
                    <span class="mx-2">/</span>
                    <span>Tracker</span>
                </nav>
                <h1 class="text-4xl font-black text-gray-900">Order Tracker</h1>
                <p class="text-gray-500 font-medium">Order ID: <span class="text-gray-900">#{{ $order->order_number }}</span></p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-3">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-bold text-gray-700">Live Status Update</span>
            </div>
        </div>

        {{-- Main Tracker Card --}}
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden mb-8">
            {{-- Status Hero Visual --}}
            <div class="p-10 text-center bg-gradient-to-b from-orange-50 to-white">
                @if($order->status === 'pending')
                    <div class="text-5xl mb-4">⏳</div>
                    <h2 class="text-2xl font-bold text-gray-800">Waiting for Confirmation</h2>
                    <p class="text-gray-500">The restaurant will see your order in a moment.</p>
                @elseif($order->status === 'preparing')
                    <div class="flex justify-center space-x-2 mb-4">
                        <span class="text-5xl animate-bounce">🍳</span>
                        <span class="text-5xl animate-pulse">🔥</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Chef is working their magic</h2>
                    <p class="text-gray-500">Your ingredients are fresh and being prepared now.</p>
                @elseif($order->status === 'ready')
                    <div class="text-5xl mb-4 animate-tada">🛍️</div>
                    <h2 class="text-2xl font-bold text-green-600">Your Order is Ready!</h2>
                    <p class="text-gray-500">Pick it up at the counter or wait for your server.</p>
                @endif
            </div>

            {{-- Progress Visualizer --}}
            <div class="px-10 pb-12">
                @php
                    $steps = [
                        'pending' => ['label' => 'Placed', 'icon' => 'fa-receipt'],
                        'confirmed' => ['label' => 'Confirmed', 'icon' => 'fa-check-double'],
                        'preparing' => ['label' => 'Cooking', 'icon' => 'fa-fire'],
                        'ready' => ['label' => 'Ready', 'icon' => 'fa-bell']
                    ];
                    if ($order->type === 'delivery') $steps['delivered'] = ['label' => 'Arrived', 'icon' => 'fa-home'];
                    else $steps['served'] = ['label' => 'Served', 'icon' => 'fa-utensils'];

                    $keys = array_keys($steps);
                    $currentIdx = array_search($order->status, $keys);
                @endphp

                <div class="relative flex items-center justify-between">
                    {{-- Progress Line Background --}}
                    <div class="absolute h-1.5 w-full bg-gray-100 rounded-full top-6"></div>
                    {{-- Active Progress Line --}}
                    <div class="absolute h-1.5 bg-orange-500 rounded-full top-6 transition-all duration-1000" 
                         style="width:' {{ ($currentIdx / (count($steps) - 1)) * 100 }}%'"></div>

                    @foreach($steps as $key => $info)
                        @php
                            $stepIdx = array_search($key, $keys);
                            $active = $stepIdx <= $currentIdx;
                            $isCurrent = $key === $order->status;
                        @endphp
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-500 
                                {{ $active ? 'bg-orange-500 text-white shadow-lg shadow-orange-200' : 'bg-white text-gray-300 border-2 border-gray-100' }}
                                {{ $isCurrent ? 'ring-4 ring-orange-100' : '' }}">
                                <i class="fas {{ $info['icon'] }}"></i>
                            </div>
                            <span class="mt-3 text-[10px] font-black uppercase tracking-widest {{ $active ? 'text-gray-900' : 'text-gray-300' }}">
                                {{ $info['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Order Content Accordion --}}
            <div x-data="{ open: false }" class="border-t border-gray-50">
                <button @click="open = !open" class="w-full px-10 py-6 flex items-center justify-between hover:bg-gray-50 transition">
                    <span class="font-bold text-gray-700">View Order Summary</span>
                    <i class="fas" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                <div x-show="open" x-transition class="px-10 pb-8 space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center text-sm">
                            <div class="flex items-center space-x-3">
                                <span class="w-6 h-6 bg-gray-100 rounded flex items-center justify-center font-bold text-gray-600 text-xs">{{ $item->quantity }}</span>
                                <span class="font-medium text-gray-800">{{ $item->menuItem->name }}</span>
                            </div>
                            <span class="text-gray-600">${{ number_format($item->total_price, 2) }}</span>
                        </div>
                    @endforeach
                    <div class="pt-4 border-t border-dashed flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total Paid</span>
                        <span class="text-xl font-black text-orange-500">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Help & Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Need Help?</p>
                    <p class="font-bold text-gray-800">Call Restaurant</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-gray-100 flex items-center space-x-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-share-alt"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Share</p>
                    <p class="font-bold text-gray-800">Order Details</p>
                </div>
            </div>
        </div>

        {{-- Auto-refresh notice --}}
        <p class="text-center mt-8 text-gray-400 text-xs italic">
            This page auto-refreshes every 30 seconds to provide real-time updates.
        </p>
    </div>
</div>

{{-- Add to your JS file or a script block --}}
<script>
    // Simple auto-refresh logic
    setTimeout(function(){
       window.location.reload(1);
    }, 30000);
</script>

<style>
    @keyframes tada {
        0% {transform: scale(1);}
        10%, 20% {transform: scale(0.9) rotate(-3deg);}
        30%, 50%, 70%, 90% {transform: scale(1.1) rotate(3deg);}
        40%, 60%, 80% {transform: scale(1.1) rotate(-3deg);}
        100% {transform: scale(1) rotate(0);}
    }
    .animate-tada {
        animation: tada 1s infinite;
    }
</style>
@endsection