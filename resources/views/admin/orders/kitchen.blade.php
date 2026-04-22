@extends('layouts.admin')
@section('title', 'Kitchen Display')
@section('content')
    <div class="mb-4 flex justify-between items-center">
        <p class="text-gray-600">{{ $orders->count() }} active orders</p>
        <button onclick="location.reload()" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            <i class="fas fa-sync-alt mr-2"></i> Refresh
        </button>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-20 bg-white rounded-xl">
            <i class="fas fa-check-circle text-6xl text-green-400 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-600">All caught up!</h2>
            <p class="text-gray-500">No pending orders in the kitchen</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-md overflow-hidden {{ $order->status === 'confirmed' ? 'border-l-4 border-yellow-500' : 'border-l-4 border-blue-500' }}">
                    <div class="p-4 {{ $order->status === 'confirmed' ? 'bg-yellow-50' : 'bg-blue-50' }}">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-lg">{{ $order->order_number }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'confirmed' ? 'bg-yellow-200 text-yellow-800' : 'bg-blue-200 text-blue-800' }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $order->table?->name ?? 'Takeaway/Delivery' }} •
                            {{ $order->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="p-4">
                        @foreach($order->items as $item)
                            <div class="flex justify-between py-2 border-b last:border-0">
                                <div>
                                    <span class="font-bold text-orange-500 mr-2">{{ $item->quantity }}x</span>
                                    <span class="font-medium">{{ $item->menuItem->name }}</span>
                                    @if($item->special_instructions)
                                        <p class="text-sm text-red-500 ml-8">⚠ {{ $item->special_instructions }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @if($order->notes)
                            <div class="mt-3 p-2 bg-yellow-50 rounded text-sm text-yellow-800">
                                <i class="fas fa-sticky-note mr-1"></i> {{ $order->notes }}
                            </div>
                        @endif
                    </div>

                    <div class="p-4 bg-gray-50 flex gap-2">
                        @if($order->status === 'confirmed')
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="preparing">
                                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 font-semibold">
                                    <i class="fas fa-fire mr-2"></i> Start Preparing
                                </button>
                            </form>
                        @elseif($order->status === 'preparing')
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ready">
                                <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 font-semibold">
                                    <i class="fas fa-check mr-2"></i> Mark Ready
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Auto refresh every 30 seconds --}}
    @push('scripts')
    <script>
        setTimeout(() => location.reload(), 30000);
    </script>
    @endpush
@endsection