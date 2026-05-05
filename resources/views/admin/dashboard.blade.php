@extends('layouts.admin')
@section('title', 'Executive Overview')

@section('content')
<div class="max-w-[1600px] mx-auto px-4 py-8">
    
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard</h1>
            <p class="text-gray-500 mt-1">Welcome back, Admin. Here's what's happening today.</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- <button class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                <i class="fas fa-download"></i> Export Report
            </button> -->
            <div class="h-10 w-[1px] bg-gray-200 mx-2"></div>
            <p class="text-sm font-medium text-gray-500">
                <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                System Live
            </p>
        </div>
    </div>

    {{-- Stats Grid: Increased Visual Weight --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @php
            $cards = [
                ['label' => "Today's Orders", 'value' => $stats['today_orders'], 'icon' => 'fa-shopping-basket', 'color' => 'blue', 'trend' => '+12%'],
                ['label' => "Today's Revenue", 'value' => '$' . number_format($stats['today_revenue'], 2), 'icon' => 'fa-wallet', 'color' => 'emerald', 'trend' => '+8.4%'],
                ['label' => "Pending Orders", 'value' => $stats['pending_orders'], 'icon' => 'fa-spinner', 'color' => 'orange', 'trend' => 'Requires Action'],
                ['label' => "Total Revenue", 'value' => '$' . number_format($stats['total_revenue'], 2), 'icon' => 'fa-chart-pie', 'color' => 'purple', 'trend' => 'Lifetime'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="relative overflow-hidden bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">{{ $card['label'] }}</p>
                    <p class="text-3xl font-black text-gray-900">{{ $card['value'] }}</p>
                    <p class="text-xs mt-2 font-bold {{ $card['color'] === 'orange' ? 'text-orange-500' : 'text-green-500' }}">
                        {{ $card['trend'] }}
                    </p>
                </div>
                <div class="w-14 h-14 bg-{{ $card['color'] }}-50 rounded-2xl flex items-center justify-center">
                    <i class="fas {{ $card['icon'] }} text-2xl text-{{ $card['color'] }}-500"></i>
                </div>
            </div>
            {{-- Decorative Background Glow --}}
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-{{ $card['color'] }}-50 rounded-full opacity-50"></div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Recent Orders: Interactive Table --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Live Orders</h2>
                <div class="flex gap-2">
                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-md text-xs font-bold uppercase">Recent</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50">
                        <tr class="text-[11px] uppercase tracking-wider text-gray-400 font-bold">
                            <th class="px-6 py-4">Order Details</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-gray-900 group-hover:text-blue-600 transition">
                                    #{{ $order->order_number }}
                                </a>
                                <p class="text-xs text-gray-400 capitalize">{{ str_replace('_', ' ', $order->type) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">
                                        {{ substr($order->customer_name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ $order->customer_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $order->status_styles }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-black text-gray-900">${{ number_format($order->total, 2) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Popular Items: Ranking UX --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">Best Sellers</h2>
                <i class="fas fa-fire text-orange-500"></i>
            </div>
            <div class="space-y-6">
                @foreach($popularItems as $item)
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center group-hover:bg-orange-50 transition">
                            <span class="text-sm font-black text-gray-400 group-hover:text-orange-500">0{{ $loop->iteration }}</span>
                        </div>
                    </div>
                    <div class="flex-1 border-b border-gray-50 pb-2">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-gray-800 text-sm group-hover:text-orange-600 transition">{{ $item->name }}</p>
                                <p class="text-xs text-gray-400">{{ $item->order_items_count }} sales</p>
                            </div>
                            <span class="text-sm font-bold text-gray-900">${{ number_format($item->price, 2) }}</span>
                        </div>
                        {{-- Mini progress bar for sales visual --}}
                        <div class="w-full bg-gray-100 h-1 mt-2 rounded-full overflow-hidden">
                            <div class="bg-orange-400 h-full rounded-full" style="width: '{{ ($item->order_items_count / $popularItems->max('order_items_count')) * 100 }}%'"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button class="w-full mt-6 py-3 bg-gray-50 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-100 transition">
                View Inventory Report
            </button>
        </div>
    </div>
</div>
@endsection