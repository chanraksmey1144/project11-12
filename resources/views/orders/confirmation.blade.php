@extends('layouts.app')
@section('title', 'Order Confirmed')

@section('content')
<div class="bg-gray-50 min-h-screen py-12" x-data="{ confetti() { /* Logic for a confetti library could go here */ } }">
    <div class="max-w-3xl mx-auto px-4">
        
        {{-- Success Hero Section --}}
        <div class="text-center mb-12">
            <div class="relative inline-block">
                {{-- Pulsing Background Effect --}}
                <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-25"></div>
                <div class="relative w-24 h-24 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-200">
                    <i class="fas fa-check text-4xl text-white"></i>
                </div>
            </div>
            <h1 class="text-4xl font-black text-gray-900 mb-3">Order Confirmed!</h1>
            <p class="text-gray-500 text-lg">We've received your order and the kitchen is getting ready.</p>
            <div class="mt-4 inline-block px-4 py-1 bg-orange-100 text-orange-700 rounded-full font-bold text-sm tracking-wide">
                REF: #{{ $order->order_number }}
            </div>
        </div>

        {{-- Order Progress Stepper --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between relative">
                {{-- Background Line --}}
                <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-100 -translate-y-1/2"></div>
                {{-- Active Progress Line --}}
                <div class="absolute top-1/2 left-0 w-1/4 h-1 bg-orange-500 -translate-y-1/2 transition-all duration-1000"></div>

                @php
                    $steps = [
                        ['icon' => 'fa-receipt', 'label' => 'Placed', 'active' => true],
                        ['icon' => 'fa-fire-alt', 'label' => 'Preparing', 'active' => false],
                        ['icon' => 'fa-concierge-bell', 'label' => 'Ready', 'active' => false],
                        ['icon' => 'fa-door-open', 'label' => 'Served', 'active' => false],
                    ];
                @endphp

                @foreach($steps as $step)
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 {{ $step['active'] ? 'bg-orange-500 text-white shadow-lg shadow-orange-200' : 'bg-white text-gray-400 border-2 border-gray-100' }} rounded-full flex items-center justify-center transition-colors">
                        <i class="fas {{ $step['icon'] }} text-sm"></i>
                    </div>
                    <span class="text-xs font-bold mt-3 {{ $step['active'] ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8">
            {{-- Order Summary Card --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-lg">Order Details</h3>
                    <span class="text-sm font-medium text-gray-500">{{ $order->created_at->format('M d, Y • h:i A') }}</span>
                </div>

                <div class="p-8">
                    {{-- Item List --}}
                    <div class="space-y-6">
                        @foreach($order->items as $item)
                        <div class="flex items-start justify-between group">
                            <div class="flex space-x-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-orange-500 font-bold">
                                    {{ $item->quantity }}x
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 group-hover:text-orange-500 transition-colors">{{ $item->menuItem->name }}</p>
                                    @if($item->special_instructions)
                                        <p class="text-xs text-gray-400 italic">"{{ $item->special_instructions }}"</p>
                                    @endif
                                </div>
                            </div>
                            <span class="font-bold text-gray-700">${{ number_format($item->total_price, 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    {{-- Financials --}}
                    <div class="mt-8 pt-8 border-t border-dashed border-gray-200 space-y-3">
                        <div class="flex justify-between text-gray-500 font-medium">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-500 font-medium">
                            <span>Tax & Fees</span>
                            <span>${{ number_format($order->tax + ($order->delivery_fee ?? 0), 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-4">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-widest font-bold">Amount Paid</p>
                                <p class="text-sm text-gray-500 font-medium">via {{ ucfirst($order->payment_method) }}</p>
                            </div>
                            <div class="text-3xl font-black text-gray-900">
                                <span class="text-orange-500 text-xl">$</span>{{ number_format($order->total, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Logistics Info Footer --}}
                <div class="bg-orange-500 p-6 flex flex-wrap gap-4 justify-around">
                    <div class="text-center text-white">
                        <p class="text-[10px] uppercase opacity-80 font-bold">Service Type</p>
                        <p class="font-bold">{{ ucfirst(str_replace('_', ' ', $order->type)) }}</p>
                    </div>
                    <div class="w-px h-8 bg-white/20 hidden md:block"></div>
                    <div class="text-center text-white">
                        <p class="text-[10px] uppercase opacity-80 font-bold">Table / Location</p>
                        <p class="font-bold">{{ $order->table?->name ?? 'Pickup' }}</p>
                    </div>
                    <div class="w-px h-8 bg-white/20 hidden md:block"></div>
                    <div class="text-center text-white">
                        <p class="text-[10px] uppercase opacity-80 font-bold">Estimated Time</p>
                        <p class="font-bold">15-20 Mins</p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('orders.track', $order) }}" class="flex-1 bg-gray-900 text-white text-center py-5 rounded-2xl font-bold shadow-xl shadow-gray-200 hover:bg-black transition-all transform hover:-translate-y-1">
                    <i class="fas fa-map-marker-alt mr-2"></i> Track My Food
                </a>
                <a href="{{ route('menu.index') }}" class="flex-1 bg-white text-gray-700 border-2 border-gray-100 text-center py-5 rounded-2xl font-bold hover:bg-gray-50 transition-all">
                    <i class="fas fa-redo mr-2"></i> Order Something Else
                </a>
            </div>

            <p class="text-center text-gray-400 text-sm">
                Need help with your order? <a href="#" class="text-orange-500 font-bold underline">Contact Support</a>
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes ping {
        75%, 100% {
            transform: scale(2);
            opacity: 0;
        }
    }
    .animate-ping {
        animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
</style>
@endsection