@extends('layouts.app')
@section('title', 'Order History')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 md:py-12" x-data="{ filter: 'all', search: '' }">
    
    {{-- Glassmorphism Header --}}
    <div class="relative mb-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight leading-none">
                    My <span class="text-orange-500">Orders</span>
                </h1>
                <p class="text-gray-500 font-medium mt-3 text-lg">Deliciousness, archived and tracked.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Live Search --}}
                <div class="relative group">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-500 transition-colors"></i>
                    <input 
                        type="text" 
                        x-model="search"
                        placeholder="Search order #..." 
                        class="w-full sm:w-64 pl-11 pr-4 py-3 bg-gray-100 border-transparent focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 rounded-2xl text-sm font-bold transition-all"
                    >
                </div>
            </div>
        </div>
        {{-- Background Decoration --}}
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-orange-100 rounded-full blur-3xl opacity-50"></div>
    </div>

    {{-- Advanced Filter Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 no-scrollbar">
        <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-gray-900 text-white shadow-xl shadow-gray-200' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-6 py-2.5 rounded-2xl text-sm font-black transition-all whitespace-nowrap">
            All Orders
        </button>
        <button @click="filter = 'active'" :class="filter === 'active' ? 'bg-orange-500 text-white shadow-xl shadow-orange-100' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-6 py-2.5 rounded-2xl text-sm font-black transition-all whitespace-nowrap flex items-center gap-2">
            Active <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
        </button>
        <button @click="filter = 'delivered'" :class="filter === 'delivered' ? 'bg-green-600 text-white shadow-xl shadow-green-100' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-6 py-2.5 rounded-2xl text-sm font-black transition-all whitespace-nowrap">
            Delivered
        </button>
    </div>

    <div class="space-y-6">
        @forelse($orders as $order)
            <div 
                x-show="(filter === 'all' || filter === '{{ strtolower($order->status) == 'delivered' ? 'delivered' : 'active' }}') && ('{{ $order->order_number }}'.includes(search))"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="group bg-white rounded-[2.5rem] border border-gray-100 p-4 transition-all duration-500 hover:shadow-[0_40px_80px_-20px_rgba(0,0,0,0.08)]"
            >
                <div class="flex flex-col lg:flex-row lg:items-center gap-8 p-2">
                    
                    {{-- Order Primary Identity --}}
                    <div class="flex flex-row lg:flex-col items-center lg:items-start justify-between lg:justify-center gap-2 min-w-[140px]">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 block mb-1">Transaction</span>
                            <h3 class="text-xl font-black text-gray-900 group-hover:text-orange-600 transition-colors">#{{ $order->order_number }}</h3>
                        </div>
                        <div class="lg:mt-4">
                            <p class="text-sm font-bold text-gray-900">{{ $order->created_at->format('d M') }}</p>
                            <p class="text-xs text-gray-400 font-medium">{{ $order->created_at->format('h:i A') }}</p>
                        </div>
                    </div>

                    {{-- Visual Item Cluster --}}
                    <div class="flex-1">
                        <div class="bg-gray-50/50 rounded-3xl p-4 flex items-center justify-between border border-gray-50">
                            <div class="flex items-center gap-5">
                                <div class="flex -space-x-4">
                                    @foreach($order->items->take(3) as $item)
                                        <div class="relative group/img">
                                            <img class="h-14 w-14 rounded-[1.25rem] ring-4 ring-white object-cover shadow-sm group-hover/img:scale-110 transition-transform cursor-pointer" 
                                                 src="{{ $item->product_image_url }}" 
                                                 alt="{{ $item->name }}"
                                                 title="{{ $item->name }}">
                                        </div>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <div class="h-14 w-14 rounded-[1.25rem] ring-4 ring-white bg-gray-900 flex items-center justify-center text-white text-xs font-black shadow-sm">
                                            +{{ $order->items->count() - 3 }}
                                        </div>
                                    @endif
                                </div>
                                <div class="hidden sm:block">
                                    <p class="font-black text-gray-800 tracking-tight leading-tight">
                                        {{ Str::limit($order->items->first()->name, 20) }}
                                    </p>
                                    <p class="text-xs text-gray-500 font-bold mt-1">Total: ${{ number_format($order->total, 2) }}</p>
                                </div>
                            </div>

                            {{-- Status Chip --}}
                            <div class="px-4 py-2 rounded-2xl flex items-center gap-3 {{ $order->status_color_classes }}">
                                @if(strtolower($order->status) !== 'delivered')
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-current opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-current"></span>
                                    </span>
                                @endif
                                <span class="text-[11px] font-black uppercase tracking-widest">{{ $order->status }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Contextual Action Area --}}
                    <div class="flex items-center gap-3">
                        @if(strtolower($order->status) === 'delivered')
                            <form action="{{ route('cart.reorder', $order) }}" method="POST" class="flex-1 lg:flex-none">
                                @csrf
                                <button class="w-full lg:w-32 bg-orange-500 hover:bg-orange-600 text-white h-14 rounded-2xl font-black text-sm transition-all active:scale-95 flex items-center justify-center gap-2 shadow-lg shadow-orange-100">
                                    Reorder
                                </button>
                            </form>
                        @else
                            <a href="{{ route('orders.track', $order) }}" class="flex-1 lg:w-44 bg-gray-900 hover:bg-black text-white h-14 rounded-2xl font-black text-sm transition-all active:scale-95 flex items-center justify-center gap-3 shadow-xl shadow-gray-200">
                                <i class="fas fa-satellite animate-bounce text-orange-500"></i> Live Track
                            </a>
                        @endif
                        
                    </div>

                </div>
            </div>
        @empty
            {{-- Perfect Empty State --}}
            <div class="bg-gray-50 rounded-[3rem] p-12 text-center border-2 border-dashed border-gray-200">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <span class="text-6xl text-gray-200">🍜</span>
                </div>
                <h2 class="text-3xl font-black text-gray-900 italic">History is empty...</h2>
                <p class="text-gray-500 mt-4 max-w-sm mx-auto font-medium">But your stomach doesn't have to be. Let's find something incredible for you.</p>
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('menu.index') }}" class="w-full sm:w-auto bg-orange-500 text-white px-10 py-4 rounded-2xl font-black hover:bg-orange-600 transition-all hover:scale-105 active:scale-95 shadow-xl shadow-orange-200">
                        Browse Menu
                    </a>
                    <a href="{{ route('promotions.index') }}" class="w-full sm:w-auto bg-white text-gray-900 px-10 py-4 rounded-2xl font-black border border-gray-200 hover:border-orange-500 transition-all">
                        View Deals
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Luxury Pagination Footer --}}
    @if($orders->hasPages())
        <div class="mt-16 flex items-center justify-center">
            <div class="bg-white px-6 py-4 rounded-[2rem] shadow-sm border border-gray-100">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection