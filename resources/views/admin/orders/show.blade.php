@extends('layouts.admin')
@section('title', 'Order Detail #' . $order->order_number)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    {{-- Top Action Bar --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-orange-500 transition-colors flex items-center gap-2 text-sm font-bold mb-2">
                <i class="fas fa-chevron-left"></i> Back to Dashboard
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Order #{{ $order->order_number }}</h1>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest border-2 {{ $order->status_border_color }} {{ $order->status_text_color }}">
                    {{ $order->status }}
                </span>
            </div>
            <p class="text-gray-500 text-sm mt-1">Placed on {{ $order->created_at->format('M d, Y') }} at {{ $order->created_at->format('h:i A') }}</p>
        </div>
        
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-white border border-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-bold hover:bg-gray-50 transition shadow-sm">
                <i class="fas fa-print mr-2"></i> Print Receipt
            </button>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="bg-gray-900 text-white rounded-xl px-4 py-2.5 font-bold text-sm focus:ring-2 focus:ring-orange-500 border-none cursor-pointer">
                    @foreach(['pending', 'confirmed', 'preparing', 'ready', 'served', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-orange-500 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">
                    Update
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Main Column: Order Content --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Quick Overview Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $stats = [
                        ['label' => 'Order Type', 'val' => str_replace('_', ' ', $order->type), 'icon' => 'fa-concierge-bell'],
                        ['label' => 'Table / Spot', 'val' => $order->table?->name ?? 'N/A', 'icon' => 'fa-chair'],
                        ['label' => 'Payment', 'val' => $order->payment_method, 'icon' => 'fa-credit-card'],
                        ['label' => 'Pay Status', 'val' => $order->payment_status, 'icon' => 'fa-check-circle', 'color' => $order->payment_status === 'paid' ? 'text-green-600' : 'text-rose-600'],
                    ];
                @endphp
                @foreach($stats as $stat)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-[10px] uppercase font-bold text-gray-400 mb-1 flex items-center gap-2">
                        <i class="fas {{ $stat['icon'] }}"></i> {{ $stat['label'] }}
                    </p>
                    <p class="font-black text-gray-900 capitalize {{ $stat['color'] ?? '' }}">{{ $stat['val'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Order Items Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="font-black text-gray-800 uppercase text-xs tracking-widest">Kitchen Ticket</h3>
                </div>
                <div class="p-6">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                                <th class="pb-4">Product</th>
                                <th class="pb-4 text-center">Price</th>
                                <th class="pb-4 text-center">Qty</th>
                                <th class="pb-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                            <tr class="group">
                                <td class="py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-gray-100">
                                            <img src="{{ $item->product_image_url }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 leading-tight">{{ $item->name }}</p>
                                            @if($item->special_instructions)
                                                <span class="inline-block mt-1 text-[11px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded font-bold">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $item->special_instructions }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 text-center text-sm font-medium text-gray-600">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="py-5 text-center font-black text-gray-900">×{{ $item->quantity }}</td>
                                <td class="py-5 text-right font-black text-gray-900">${{ number_format($item->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Financial Breakdown --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                        <div class="w-full md:w-64 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Subtotal</span>
                                <span class="text-gray-900 font-bold">${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Tax (Vat)</span>
                                <span class="text-gray-900 font-bold">${{ number_format($order->tax, 2) }}</span>
                            </div>
                            @if($order->delivery_fee > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Delivery Fee</span>
                                <span class="text-gray-900 font-bold">${{ number_format($order->delivery_fee, 2) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="text-lg font-black text-gray-900">Total</span>
                                <span class="text-2xl font-black text-orange-500">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar: Customer & Payment --}}
        <div class="space-y-6">
            {{-- Customer Card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 bg-gray-900">
                    <h3 class="text-white font-bold mb-4 text-xs uppercase tracking-widest opacity-80">Customer Profile</h3>
                    <div class="flex items-center gap-4 text-white">
                        <div class="w-12 h-12 rounded-full bg-orange-500 flex items-center justify-center font-black text-lg">
                            {{ substr($order->customer_name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-black text-lg">{{ $order->customer_name }}</p>
                            <p class="text-orange-200 text-xs">{{ $order->customer_phone }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    @if($order->delivery_address)
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Delivery Destination</p>
                        <p class="text-sm text-gray-700 font-medium leading-relaxed">{{ $order->delivery_address }}</p>
                    </div>
                    @endif
                    @if($order->notes)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kitchen Notes</p>
                        <p class="text-xs text-gray-600 italic">"{{ $order->notes }}"</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Payment Management --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-black text-gray-800 uppercase text-xs tracking-widest mb-4">Settlement</h3>
                <form action="{{ route('admin.orders.update-payment', $order) }}" method="POST" class="space-y-3">
                    @csrf @method('PATCH')
                    <div class="relative">
                        <select name="payment_status" class="w-full bg-gray-50 border-2 border-gray-100 rounded-xl px-4 py-3 font-bold text-gray-700 appearance-none focus:border-orange-500 focus:ring-0 transition">
                            <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Pending Payment</option>
                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid & Closed</option>
                            <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                    <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-xl font-bold hover:bg-gray-800 transition shadow-lg">
                        Update Payment Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
