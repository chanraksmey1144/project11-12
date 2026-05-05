@extends('layouts.admin')
@section('title', 'Kitchen Display System')
@section('content')
<div class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen py-6">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
                    <i class="fas fa-fire text-orange-500"></i>
                    <span>Kitchen Display System</span>
                </h1>
                <p class="text-gray-600 mt-3 flex items-center gap-2">
                    <span class="w-3 h-3 bg-orange-500 rounded-full animate-pulse"></span>
                    <span id="order-count">{{ $orders->count() }}</span> active orders 
                    <span class="text-xs bg-orange-200 text-orange-800 px-2 py-1 rounded-full ml-2" id="confirmed-count">0 Confirmed</span>
                </p>
            </div>
            
            <div class="flex flex-wrap gap-3 w-full md:w-auto">
                <button onclick="window.location.reload()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold flex items-center gap-2 transition transform hover:scale-105 active:scale-95 shadow-md">
                    <i class="fas fa-sync-alt"></i> 
                    <span>Refresh</span>
                </button>
                <select id="filterStatus" class="bg-white text-gray-800 px-4 py-2.5 rounded-lg border border-gray-300 font-medium cursor-pointer transition hover:border-gray-400 shadow-sm">
                    <option value="all">All Orders</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="preparing">Preparing</option>
                </select>
                <label class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-lg border border-gray-200 cursor-pointer hover:border-gray-300 transition shadow-sm">
                    <input type="checkbox" id="soundToggle" class="w-4 h-4 cursor-pointer" />
                    <span class="text-sm font-medium text-gray-700">Sound</span>
                </label>
                <label class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-lg border border-gray-200 cursor-pointer hover:border-gray-300 transition shadow-sm">
                    <input type="checkbox" id="pauseRefresh" class="w-4 h-4 cursor-pointer" />
                    <span class="text-sm font-medium text-gray-700">Pause</span>
                </label>
            </div>
        </div>

        <!-- Kitchen Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-yellow-500">
                <div class="text-gray-600 text-sm font-semibold mb-1">CONFIRMED</div>
                <div class="text-3xl font-black text-yellow-600" id="stat-confirmed">{{ $orders->where('status', 'confirmed')->count() }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                <div class="text-gray-600 text-sm font-semibold mb-1">PREPARING</div>
                <div class="text-3xl font-black text-blue-600" id="stat-preparing">{{ $orders->where('status', 'preparing')->count() }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
                <div class="text-gray-600 text-sm font-semibold mb-1">READY</div>
                <div class="text-3xl font-black text-green-600" id="stat-ready">0</div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-purple-500">
                <div class="text-gray-600 text-sm font-semibold mb-1">AVG TIME</div>
                <div class="text-3xl font-black text-purple-600" id="avg-time">--</div>
            </div>
        </div>

        <!-- Orders Grid -->
        @if($orders->isEmpty())
            <div class="text-center py-24 bg-white rounded-2xl shadow-lg">
                <i class="fas fa-check-circle text-8xl text-green-400 mb-6 opacity-80"></i>
                <h2 class="text-3xl font-bold text-gray-700 mb-2">All caught up!</h2>
                <p class="text-gray-500 text-lg">No active orders in the kitchen</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="orders-grid">
                @foreach($orders as $order)
                    @php
                        $urgentClass = $order->status === 'confirmed' ? 'ring-2 ring-yellow-400 animate-pulse' : '';
                        $timeSinceOrder = now()->diffInMinutes($order->created_at);
                        $isOverdue = $timeSinceOrder > 30;
                    @endphp
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden transition-all hover:shadow-xl border-l-4 {{ $order->status === 'confirmed' ? 'border-yellow-500' : 'border-blue-500' }} {{ $urgentClass }} {{ $isOverdue ? 'ring-2 ring-red-500' : '' }}" 
                         data-order-id="{{ $order->id }}" 
                         data-created="{{ $order->created_at->timestamp }}"
                         data-status="{{ $order->status }}"
                         data-filter-status="{{ $order->status }}"
                         id="order-{{ $order->id }}">
                        
                        <!-- Header -->
                        <div class="p-5 {{ $order->status === 'confirmed' ? 'bg-gradient-to-r from-yellow-50 to-orange-50' : 'bg-gradient-to-r from-blue-50 to-cyan-50' }}">
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-black text-xl text-gray-900">{{ $order->order_number }}</h3>
                                        @if($isOverdue)
                                            <span class="px-2 py-0.5 bg-red-500 text-white text-xs font-bold rounded animate-pulse">OVERDUE</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-600 mt-2 space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-table text-gray-400 w-4"></i>
                                            <span class="truncate font-medium">{{ $order->table?->name ?? 'Takeaway' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-clock text-orange-500 w-4"></i>
                                            <span data-timer="{{ $order->id }}" class="font-semibold text-orange-600">{{ $order->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if($order->customer_name)
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-user text-gray-400 w-4"></i>
                                                <span class="truncate text-xs">{{ $order->customer_name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="block px-3 py-1.5 rounded-full text-xs font-black {{ $order->status === 'confirmed' ? 'bg-yellow-200 text-yellow-900' : 'bg-blue-200 text-blue-900' }} shadow-sm whitespace-nowrap">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                    @if($order->items->count() > 5)
                                        <span class="block text-xs text-gray-600 mt-2 font-semibold">{{ $order->items->count() }} items</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="p-5 border-t border-gray-100">
                            <h4 class="text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Order Items</h4>
                            <div class="space-y-2 max-h-60 overflow-y-auto custom-scrollbar">
                                @foreach($order->items as $item)
                                    <div class="flex gap-3 pb-2 border-b border-gray-100 last:border-0">
                                        <div class="flex-shrink-0 w-9 h-9 bg-orange-100 rounded-lg flex items-center justify-center shadow-sm font-black text-orange-600 text-sm">
                                            {{ $item->quantity }}x
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-bold text-gray-800 text-sm leading-tight">{{ $item->menuItem->name ?? 'Unknown' }}</p>
                                            @if($item->special_instructions)
                                                <p class="text-xs text-red-700 mt-1 flex items-start gap-1 bg-red-50 p-1.5 rounded border border-red-200 font-semibold">
                                                    <i class="fas fa-exclamation-circle flex-shrink-0 mt-0.5"></i>
                                                    <span class="line-clamp-2">{{ $item->special_instructions }}</span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->notes)
                                <div class="mt-3 p-2.5 bg-yellow-50 rounded-lg border border-yellow-200">
                                    <p class="text-xs font-semibold text-yellow-900 flex items-start gap-1.5">
                                        <i class="fas fa-sticky-note flex-shrink-0 mt-0.5"></i>
                                        <span class="line-clamp-2">{{ $order->notes }}</span>
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex gap-2">
                            @if($order->status === 'confirmed')
                                <button onclick="kitchen.updateOrderStatus('{{ $order->id }}', 'preparing', event)" 
                                        class="flex-1 bg-blue-500 hover:bg-blue-600 active:bg-blue-700 text-white py-2.5 px-3 rounded-lg font-bold text-xs md:text-sm transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105 active:scale-95 shadow-md">
                                    <i class="fas fa-fire"></i> 
                                    <span>Preparing</span>
                                </button>
                            @elseif($order->status === 'preparing')
                                <button onclick="kitchen.updateOrderStatus('{{ $order->id }}', 'ready', event)" 
                                        class="flex-1 bg-green-500 hover:bg-green-600 active:bg-green-700 text-white py-2.5 px-3 rounded-lg font-bold text-xs md:text-sm transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105 active:scale-95 shadow-md">
                                    <i class="fas fa-check-circle"></i> 
                                    <span>Ready</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Scrollbar styling -->
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

@push('scripts')
<script>
    // Kitchen Display System - Enhanced Version
    class KitchenDisplay {
        constructor() {
            this.soundEnabled = localStorage.getItem('kitchenSound') === 'true';
            this.pauseRefresh = false;
            this.timerInterval = null;
            this.refreshInterval = null;
            this.statsInterval = null;
            this.currentFilter = 'all';
            this.init();
        }

        init() {
            this.setupEventListeners();
            this.startTimers();
            this.startAutoRefresh();
            this.updateStats();
            this.startStatsRefresh();
        }

        setupEventListeners() {
            const soundToggle = document.getElementById('soundToggle');
            const pauseRefreshToggle = document.getElementById('pauseRefresh');
            const filterSelect = document.getElementById('filterStatus');
            
            if (soundToggle) {
                soundToggle.checked = this.soundEnabled;
                soundToggle.addEventListener('change', (e) => {
                    this.soundEnabled = e.target.checked;
                    localStorage.setItem('kitchenSound', this.soundEnabled);
                });
            }
            
            if (pauseRefreshToggle) {
                pauseRefreshToggle.addEventListener('change', (e) => {
                    this.pauseRefresh = e.target.checked;
                });
            }

            if (filterSelect) {
                filterSelect.addEventListener('change', (e) => {
                    this.currentFilter = e.target.value;
                    this.applyFilter();
                });
            }
        }

        applyFilter() {
            const cards = document.querySelectorAll('[data-filter-status]');
            cards.forEach(card => {
                const status = card.getAttribute('data-filter-status');
                if (this.currentFilter === 'all' || status === this.currentFilter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        updateStats() {
            const cards = document.querySelectorAll('[data-filter-status]');
            let confirmedCount = 0;
            let preparingCount = 0;
            let totalTime = 0;
            let orderCount = 0;

            cards.forEach(card => {
                const status = card.getAttribute('data-filter-status');
                const created = parseInt(card.getAttribute('data-created'));
                const now = Math.floor(Date.now() / 1000);
                const diff = now - created;

                if (status === 'confirmed') confirmedCount++;
                if (status === 'preparing') preparingCount++;

                if (orderCount < 20) { // Limit for reasonable average
                    totalTime += diff;
                    orderCount++;
                }
            });

            const avgTime = orderCount > 0 ? Math.floor(totalTime / orderCount / 60) : 0;
            
            document.getElementById('confirmed-count').textContent = confirmedCount + ' Confirmed';
            document.getElementById('stat-confirmed').textContent = confirmedCount;
            document.getElementById('stat-preparing').textContent = preparingCount;
            document.getElementById('avg-time').textContent = avgTime + ' min';
        }

        startStatsRefresh() {
            if (this.statsInterval) clearInterval(this.statsInterval);
            this.statsInterval = setInterval(() => this.updateStats(), 10000);
        }

        playNotificationSound(type = 'ready') {
            if (!this.soundEnabled) return;
            
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                
                if (type === 'ready') {
                    // Ready notification: pleasant double beep
                    this.playBeep(audioContext, 600, 0.2);
                    setTimeout(() => this.playBeep(audioContext, 800, 0.2), 250);
                } else if (type === 'error') {
                    // Error notification: warning sound
                    this.playBeep(audioContext, 400, 0.3);
                }
            } catch (error) {
                console.warn('Audio notification unavailable:', error);
            }
        }

        playBeep(audioContext, frequency, duration = 0.2) {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = frequency;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + duration);
        }

        updateOrderStatus(orderId, status, event) {
            if (!event) return;
            event.preventDefault();
            
            const button = event.target.closest('button');
            if (!button) {
                console.error('Button not found');
                return;
            }
            
            button.disabled = true;
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            const validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'delivered', 'cancelled'];
            if (!validStatuses.includes(status)) {
                console.error('Invalid status:', status);
                button.disabled = false;
                button.innerHTML = originalHTML;
                this.showNotification('Invalid order status. Please refresh and try again.', 'error');
                return;
            }
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!csrfToken) {
                console.error('CSRF token not found');
                button.disabled = false;
                button.innerHTML = originalHTML;
                this.showNotification('Security token missing. Please refresh the page.', 'error');
                return;
            }
            
            fetch(`/admin/orders/${orderId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => {
                if (response.status === 401 || response.status === 403) {
                    throw new Error('Authentication failed. Please log in again.');
                }
                if (response.status === 404) {
                    throw new Error('Order not found. It may have been deleted.');
                }
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || `Server error: ${response.status}`);
                    }).catch(() => {
                        throw new Error(`Server error: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (status === 'ready') {
                    this.playNotificationSound('ready');
                }
                
                const orderCard = document.getElementById(`order-${orderId}`);
                if (orderCard) {
                    if (status === 'ready') {
                        orderCard.classList.add('opacity-60');
                        orderCard.style.animation = 'pulse 2s infinite';
                    } else {
                        orderCard.setAttribute('data-status', status);
                        if (status === 'preparing') {
                            orderCard.classList.remove('ring-2', 'ring-yellow-400', 'animate-pulse');
                        }
                    }
                }
                
                this.showNotification('Order status updated successfully', 'success');
                this.updateStats();
                
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                console.error('Error updating order:', error);
                const errorMsg = error.message || 'Failed to update order status';
                this.showNotification(errorMsg, 'error');
                this.playNotificationSound('error');
                
                button.disabled = false;
                button.innerHTML = originalHTML;
            });
        }
        
        showNotification(message, type = 'info') {
            const existing = document.getElementById('kitchen-notification');
            if (existing) existing.remove();
            
            const notification = document.createElement('div');
            notification.id = 'kitchen-notification';
            const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            notification.className = `fixed top-4 right-4 px-6 py-4 rounded-lg text-white font-semibold shadow-xl z-50 ${bgColor} animate-bounce`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'fadeOut 0.5s ease-out forwards';
                setTimeout(() => notification.remove(), 500);
            }, 4500);
        }

        startTimers() {
            if (this.timerInterval) clearInterval(this.timerInterval);
            
            this.timerInterval = setInterval(() => {
                document.querySelectorAll('[data-timer]').forEach(el => {
                    const orderId = el.getAttribute('data-timer');
                    const card = document.getElementById(`order-${orderId}`);
                    
                    if (card) {
                        const created = parseInt(card.getAttribute('data-created'));
                        const now = Math.floor(Date.now() / 1000);
                        const diff = now - created;
                        
                        let text = '';
                        if (diff < 60) {
                            text = 'Just now';
                        } else if (diff < 3600) {
                            text = Math.floor(diff / 60) + 'min ago';
                        } else if (diff < 86400) {
                            text = Math.floor(diff / 3600) + 'h ago';
                        } else {
                            text = Math.floor(diff / 86400) + 'd ago';
                        }
                        
                        if (el.textContent !== text) {
                            el.textContent = text;
                        }
                    }
                });
            }, 20000);
        }

        startAutoRefresh() {
            if (this.refreshInterval) clearInterval(this.refreshInterval);
            
            this.refreshInterval = setInterval(() => {
                if (!this.pauseRefresh) {
                    location.reload();
                }
            }, 30000);
        }

        destroy() {
            if (this.timerInterval) clearInterval(this.timerInterval);
            if (this.refreshInterval) clearInterval(this.refreshInterval);
            if (this.statsInterval) clearInterval(this.statsInterval);
        }
    }

    // Global instance
    let kitchen = null;
    
    document.addEventListener('DOMContentLoaded', () => {
        kitchen = new KitchenDisplay();
    });
    
    window.addEventListener('beforeunload', () => {
        if (kitchen) kitchen.destroy();
    });

    document.addEventListener('visibilitychange', () => {
        if (!kitchen) return;
        if (document.hidden) {
            kitchen.pauseRefresh = true;
        } else {
            kitchen.pauseRefresh = false;
        }
    });
</script>

<style>
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endpush
@endsection
