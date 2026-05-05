@extends('layouts.admin')

@section('title', 'Order Analytics')

@section('content')
@php
    $statCards = [
        ['label' => 'Orders Today', 'value' => $stats['total_orders_today'] ?? 0, 'icon' => 'fa-receipt', 'tone' => 'blue'],
        ['label' => 'Completed', 'value' => $stats['completed_orders'] ?? 0, 'icon' => 'fa-circle-check', 'tone' => 'emerald'],
        ['label' => 'Completion Rate', 'value' => ($stats['completion_rate'] ?? 0).'%', 'icon' => 'fa-chart-line', 'tone' => 'orange'],
        ['label' => 'Revenue Today', 'value' => '$'.number_format($stats['total_revenue_today'] ?? 0, 2), 'icon' => 'fa-wallet', 'tone' => 'violet'],
    ];

    $toneClasses = [
        'blue' => 'bg-blue-50 text-blue-600 border-blue-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
        'orange' => 'bg-orange-50 text-orange-600 border-orange-100',
        'violet' => 'bg-violet-50 text-violet-600 border-violet-100',
    ];

    $maxRevenue = collect($dailyRevenue)->max('revenue') ?: 1;
@endphp

<div class="space-y-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-bold uppercase text-orange-500">Operations</p>
            <h1 class="mt-2 text-3xl font-black text-gray-900">Order Analytics</h1>
            <p class="mt-2 text-sm font-medium text-gray-500">Live order performance, kitchen load, and revenue movement.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
            <i class="fas fa-list"></i>
            Orders
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach($statCards as $card)
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400">{{ $card['label'] }}</p>
                        <p class="mt-3 text-3xl font-black text-gray-900">{{ $card['value'] }}</p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border {{ $toneClasses[$card['tone']] }}">
                        <i class="fas {{ $card['icon'] }}"></i>
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-black text-gray-900">Revenue Trend</h2>
                    <p class="mt-1 text-sm text-gray-500">Last 7 days plus today.</p>
                </div>
                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">{{ count($dailyRevenue) }} days</span>
            </div>

            <div class="flex h-72 items-end gap-3">
                @foreach($dailyRevenue as $day)
                    @php $height = max(8, (($day['revenue'] ?? 0) / $maxRevenue) * 100); @endphp
                    <div class="flex min-w-0 flex-1 flex-col items-center gap-3">
                        <div class="flex h-56 w-full items-end rounded-xl bg-gray-50 px-2">
                            <div class="w-full rounded-t-lg bg-orange-500 transition-all" style="height: '{{ $height }}% '"></div>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-black text-gray-700">${{ number_format($day['revenue'] ?? 0, 0) }}</p>
                            <p class="mt-1 text-[11px] font-bold uppercase text-gray-400">{{ \Carbon\Carbon::parse($day['date'])->format('M j') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-gray-900">Kitchen Load</h2>
            <div class="mt-6 space-y-4">
                @foreach([
                    'Confirmed' => $kitchenStats['confirmed'] ?? 0,
                    'Preparing' => $kitchenStats['preparing'] ?? 0,
                    'Ready' => $kitchenStats['ready'] ?? 0,
                    'Oldest Age' => ($kitchenStats['oldest_order_age'] ?? 0).' min',
                    'Avg Prep' => ($stats['avg_prep_time_minutes'] ?? 0).' min',
                ] as $label => $value)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0">
                        <span class="text-sm font-bold text-gray-500">{{ $label }}</span>
                        <span class="text-lg font-black text-gray-900">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-gray-900">Order Types</h2>
            <div class="mt-6 space-y-4">
                @foreach(['dine_in' => 'Dine In', 'takeaway' => 'Takeaway', 'delivery' => 'Delivery'] as $key => $label)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-gray-500">{{ $label }}</span>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-black text-gray-900">{{ $orderTypes[$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-gray-900">Customer Signals</h2>
            <div class="mt-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-500">Customers Today</span>
                    <span class="text-lg font-black text-gray-900">{{ $customerInsights['total_customers'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-500">Repeat Customers</span>
                    <span class="text-lg font-black text-gray-900">{{ $customerInsights['repeat_customers'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-500">Avg Order Value</span>
                    <span class="text-lg font-black text-gray-900">${{ number_format($customerInsights['avg_order_value'] ?? 0, 2) }}</span>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-gray-900">Best Sellers</h2>
            <div class="mt-6 space-y-4">
                @forelse($bestSellers as $item)
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-black text-gray-900">{{ $item->name }}</p>
                            <p class="text-xs font-bold text-gray-400">{{ $item->total_sold }} sold</p>
                        </div>
                        <span class="text-sm font-black text-orange-600">${{ number_format($item->total_revenue, 2) }}</span>
                    </div>
                @empty
                    <p class="text-sm font-bold text-gray-400">No completed sales yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
