@extends('layouts.app')
@section('title', 'Order History')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex justify-between items-end mb-10">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">My Orders</h1>
            <p class="text-gray-500 mt-2">Track, manage, and reorder your favorites.</p>
        </div>
        <div class="hidden md:block">
            <span class="text-sm font-medium text-gray-400">Total Orders: {{ $orders->total() }}</span>
        </div>
    </div>

    @forelse($orders as $order)
        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex flex-col md:flex-row justify-between gap-6">
                
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-orange-600 bg-orange-50 px-2 py-1 rounded">
                            {{ $order->type }}
                        </span>
                        <h3 class="font-bold text-xl text-gray-800">#{{ $order->order_number }}</h3>
                    </div>
                    
                    <p class="text-gray-400 text-sm flex items-center gap-2">
                        <i class="far fa-calendar"></i> {{ $order->created_at->format('M d, Y') }} 
                        <span class="text-gray-200">|</span> 
                        <i class="far fa-clock"></i> {{ $order->created_at->format('h:i A') }}
                    </p>

                    <div class="mt-4 flex -space-x-2 overflow-hidden">
                        @foreach($order->items->take(4) as $item)
                            <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white object-cover" 
                                 src="{{ $item->product_image_url }}" 
                                 alt="{{ $item->name }}"
                                 title="{{ $item->name }}">
                        @endforeach
                        @if($order->items->count() > 4)
                            <div class="flex items-center justify-center h-10 w-10 rounded-full bg-gray-100 border-2 border-white text-xs font-medium text-gray-500">
                                +{{ $order->items->count() - 4 }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col items-end justify-between min-w-[180px]">
                    <div class="text-right">
                        <p class="text-2xl font-black text-gray-900">${{ number_format($order->total, 2) }}</p>
                        <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tighter {{ $order->status_color_classes }}">
                            <span class="w-2 h-2 rounded-full mr-2 animate-pulse bg-current"></span>
                            {{ $order->status }}
                        </div>
                    </div>

                    <div class="flex gap-2 w-full mt-6">
                        <a href="{{ route('orders.track', $order) }}" 
                           class="flex-1 text-center bg-gray-900 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-orange-600 transition-colors shadow-lg shadow-gray-200">
                           Track Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
             <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                <i class="fas fa-utensils text-3xl text-gray-300"></i>
             </div>
             <h3 class="text-2xl font-bold text-gray-800">Hungry?</h3>
             <p class="text-gray-500 mt-2">You haven't placed any orders yet.</p>
             <a href="{{ route('menu.index') }}" class="inline-block mt-8 bg-orange-500 text-white px-8 py-3 rounded-2xl font-bold hover:bg-orange-600 transition-all shadow-orange-200 shadow-lg">
                Browse Menu
             </a>
        </div>
    @endforelse

    <div class="mt-10">
        {{ $orders->links() }}
    </div>
</div>
@endsection