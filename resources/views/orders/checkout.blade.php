@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="bg-gray-50 min-h-screen py-12" x-data="{ orderType: 'dine_in', paymentMethod: 'cash' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header Section --}}
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('cart.index') }}" class="p-2 bg-white rounded-full shadow-sm hover:text-orange-500 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900">Finalize Order</h1>
        </div>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                {{-- Left Column: Details (8 Cols) --}}
                <div class="lg:col-span-8 space-y-8">
                    
                    {{-- 1. Order Type Selection --}}
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <span class="w-8 h-8 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold mr-3">1</span>
                            <h2 class="text-xl font-bold text-gray-800">How would you like your food?</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach(['dine_in' => ['icon' => 'fa-chair', 'label' => 'Dine In'], 'takeaway' => ['icon' => 'fa-shopping-bag', 'label' => 'Takeaway'], 'delivery' => ['icon' => 'fa-motorcycle', 'label' => 'Delivery']] as $value => $info)
                            <label class="relative group">
                                <input type="radio" name="type" value="{{ $value }}" x-model="orderType" class="sr-only">
                                <div :class="orderType === '{{ $value }}' ? 'border-orange-500 bg-orange-50 ring-2 ring-orange-200' : 'border-gray-200 hover:border-orange-200'" 
                                     class="p-5 border-2 rounded-2xl text-center transition-all cursor-pointer transform group-active:scale-95">
                                    <i class="fas {{ $info['icon'] }} text-2xl mb-2" :class="orderType === '{{ $value }}' ? 'text-orange-500' : 'text-gray-400'"></i>
                                    <p class="font-bold text-gray-700">{{ $info['label'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        {{-- Conditional Inputs --}}
                        <div class="mt-6 pt-6 border-t border-gray-50">
                            <template x-if="orderType === 'dine_in'">
                                <div x-transition>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Assign Table</label>
                                    <select name="table_id" required class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 py-3 px-4">
                                        <option value="">Choose your table...</option>
                                        @foreach($tables as $table)
                                            <option value="{{ $table->id }}">{{ $table->name }} ({{ $table->capacity }} seats)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </template>

                            <template x-if="orderType === 'delivery'">
                                <div x-transition>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Address</label>
                                    <textarea name="delivery_address" rows="3" required placeholder="Street name, Building, Apartment number..." 
                                              class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 py-3 px-4"></textarea>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- 2. Personal Info & Payment --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                            <h2 class="text-lg font-bold text-gray-800 mb-4">Customer Info</h2>
                            <div class="space-y-4">
                                <input type="text" name="customer_name" value="{{ auth()->user()->name }}" placeholder="Full Name" required 
                                       class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 py-3 px-4">
                                <input type="tel" name="customer_phone" value="{{ auth()->user()->phone }}" placeholder="Phone Number" required 
                                       class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 py-3 px-4">
                            </div>
                        </section>

                        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                            <h2 class="text-lg font-bold text-gray-800 mb-4">Payment Method</h2>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['cash' => 'fa-money-bill-wave', 'card' => 'fa-credit-card', 'online' => 'fa-mobile-alt'] as $p_type => $p_icon)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $p_type }}" x-model="paymentMethod" class="sr-only">
                                    <div :class="paymentMethod === '{{ $p_type }}' ? 'bg-orange-500 text-white shadow-lg shadow-orange-200' : 'bg-gray-50 text-gray-400'" 
                                         class="py-4 rounded-xl text-center transition-all duration-300">
                                        <i class="fas {{ $p_icon }} text-xl"></i>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            <p class="text-center mt-3 text-xs font-medium text-gray-500 uppercase tracking-widest" x-text="paymentMethod"></p>
                        </section>
                    </div>

                    {{-- 3. Notes --}}
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                        <label class="block text-lg font-bold text-gray-800 mb-4">Special Instructions</label>
                        <textarea name="notes" rows="2" placeholder="Allergies, door codes, or extra sauce? Let us know..." 
                                  class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 py-3 px-4"></textarea>
                    </section>
                </div>

                {{-- Right Column: Summary (4 Cols) --}}
                <div class="lg:col-span-4 lg:sticky lg:top-8">
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                        <div class="p-6 bg-gray-900">
                            <h2 class="text-xl font-bold text-white">Order Summary</h2>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4 max-h-80 overflow-y-auto mb-6 pr-2 custom-scrollbar">
                                @foreach($cart as $item)
                                <div class="flex justify-between items-center group">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800">{{ $item['name'] }}</span>
                                        <span class="text-xs text-gray-500">Qty: {{ $item['quantity'] }}</span>
                                    </div>
                                    <span class="font-semibold text-gray-700">{{ $settings['currency'] ?? '$' }}{{ number_format($item['unit_price'] * $item['quantity'], 2) }}</span>
                                </div>
                                @endforeach
                            </div>

                            <div class="space-y-3 border-t border-dashed border-gray-200 pt-6">
                                <div class="flex justify-between text-gray-500">
                                    <span>Subtotal</span>
                                    <span class="font-medium text-gray-800">{{ $settings['currency'] ?? '$' }}{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Service Tax</span>
                                    <span class="font-medium text-gray-800">{{ $settings['currency'] ?? '$' }}{{ number_format($tax, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-2">
                                    <span class="text-lg font-bold text-gray-900">Total Amount</span>
                                    <span class="text-2xl font-black text-orange-500">{{ $settings['currency'] ?? '$' }}{{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            {{-- Error Alerts --}}
                            @if ($errors->any())
                            <div class="mt-4 p-3 bg-red-50 rounded-lg text-red-600 text-xs">
                                <ul class="list-disc pl-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-5 rounded-2xl font-bold mt-8 shadow-xl shadow-orange-200 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center space-x-3">
                                <span>Place My Order</span>
                                <i class="fas fa-chevron-right text-sm opacity-70"></i>
                            </button>
                            
                            <p class="text-center text-gray-400 text-xs mt-4">
                                <i class="fas fa-lock mr-1"></i> Secure Checkout
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* Subtle scrollbar for the summary */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
</style>
@endsection