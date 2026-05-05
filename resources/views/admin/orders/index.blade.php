@extends('layouts.admin')
@section('title', 'Manage Orders')

@section('content')
<div class="max-w-[1600px] mx-auto px-4 py-8">
    
    {{-- Header with Quick Stats --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-8 gap-6">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Order Management</h1>
            <p class="text-gray-500">Monitor live activity and process incoming requests.</p>
        </div>
        
        <div class="flex gap-4 overflow-x-auto pb-2 lg:pb-0">
            <!-- <div class="bg-orange-50 border border-orange-100 px-4 py-2 rounded-xl flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                </span>
                <span class="text-sm font-bold text-orange-700">{{ $orders->where('status', 'pending')->count() }} New Orders</span>
            </div> -->
        </div>
    </div>

    {{-- Advanced Filter Bar --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2 mb-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <div class="flex-1 min-w-[200px] relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" placeholder="Search by #Order, Name, or Phone..." 
                    value="{{ request('search') }}"
                    class="w-full pl-11 pr-4 py-3 rounded-xl border-none bg-gray-50 focus:ring-2 focus:ring-orange-500 transition text-sm">
            </div>

            <div class="flex flex-wrap gap-2">
                <select name="status" class="bg-gray-50 border-none rounded-xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-orange-500 cursor-pointer">
                    <option value="">All Statuses</option>
                    @foreach(['pending', 'confirmed', 'preparing', 'ready', 'served', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>

                <select name="type" class="bg-gray-50 border-none rounded-xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-orange-500 cursor-pointer">
                    <option value="">All Types</option>
                    @foreach(['dine_in', 'takeaway', 'delivery'] as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>

                <input type="date" name="date" value="{{ request('date') }}" 
                    class="bg-gray-50 border-none rounded-xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-orange-500">

                <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-gray-200">
                    Apply Filters
                </button>
                
                @if(request()->anyFilled(['status', 'type', 'date', 'search']))
                    <a href="{{ route('admin.orders.index') }}" class="bg-gray-100 text-gray-500 px-4 py-3 rounded-xl hover:bg-gray-200 transition">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase">Order Info</th>
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase">Customer</th>
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase">Details</th>
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase text-center">Operational Status</th>
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase text-center">Payment</th>
                        <th class="px-6 py-4 text-[11px] font-uppercase tracking-widest text-gray-400 font-bold uppercase text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-orange-50/20 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-gray-100 rounded-lg group-hover:bg-white transition">
                                        <i class="fas {{ $order->type == 'delivery' ? 'fa-truck' : ($order->type == 'dine_in' ? 'fa-utensils' : 'fa-shopping-bag') }} text-gray-400"></i>
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-black text-gray-900 hover:text-orange-600">#{{ $order->order_number }}</a>
                                        <p class="text-[11px] text-gray-400 font-bold">{{ $order->created_at->format('h:i A') }} • {{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-gray-800">{{ $order->customer_name }}</p>
                                <p class="text-xs text-gray-400">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-700">${{ number_format($order->total, 2) }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->items->count() }} Items</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-block">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" 
                                        class="appearance-none text-xs font-bold px-3 py-1.5 rounded-full border-2 transition-all cursor-pointer {{ $order->status_border_color }} {{ $order->status_bg_color }} {{ $order->status_text_color }}">
                                        @foreach(['pending', 'confirmed', 'preparing', 'ready', 'served', 'delivered', 'cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.orders.update-payment', $order) }}" method="POST" class="inline-block">
                                    @csrf @method('PATCH')
                                    <select name="payment_status" onchange="this.form.submit()" 
                                        class="appearance-none text-[10px] uppercase tracking-tighter font-black px-3 py-1 rounded-md border transition-all cursor-pointer
                                        {{ $order->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-rose-50 border-rose-200 text-rose-600' }}">
                                        <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="p-2 hover:bg-white rounded-lg text-gray-400 hover:text-blue-500 transition shadow-sm border border-transparent hover:border-gray-100">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button onclick="window.print()" class="p-2 hover:bg-white rounded-lg text-gray-400 hover:text-gray-900 transition shadow-sm border border-transparent hover:border-gray-100">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <i class="fas fa-search text-4xl text-gray-200 mb-4"></i>
                                    <h3 class="text-lg font-bold text-gray-800">No orders found</h3>
                                    <p class="text-sm text-gray-500">Try adjusting your filters or search query.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection