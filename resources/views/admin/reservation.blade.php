@extends('layouts.admin')
@section('title', 'Reservations Control')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8">
    
    {{-- Header & Live Intelligence --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-orange-500 mb-2">
                <i class="fas fa-concierge-bell"></i>
                <span>Front of House</span>
            </nav>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Reservations</h1>
            <p class="text-gray-500 mt-1 font-medium">Managing {{ $reservations->total() }} active bookings for this window.</p>
        </div>
        
        {{-- Real-time Stats Cards --}}
        <div class="flex flex-wrap gap-3">
            <div class="bg-white border border-gray-100 p-4 rounded-3xl shadow-sm flex items-center gap-4 min-w-[160px]">
                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clock text-sm"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pending</p>
                    <p class="text-xl font-black text-gray-900">{{ $reservations->where('status', 'pending')->count() }}</p>
                </div>
            </div>
            <div class="bg-white border border-gray-100 p-4 rounded-3xl shadow-sm flex items-center gap-4 min-w-[160px]">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-check-double text-sm"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Confirmed</p>
                    <p class="text-xl font-black text-gray-900">{{ $reservations->where('status', 'confirmed')->count() }}</p>
                </div>
            </div>
            <button class="bg-gray-900 text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-gray-200 active:scale-95 flex items-center gap-3">
                <i class="fas fa-plus"></i>
                <span>Walk-In Booking</span>
            </button>
        </div>
    </div>

    {{-- Advanced Filtering Toolbar --}}
    <div class="bg-white p-2 rounded-3xl shadow-sm border border-gray-100 flex flex-wrap gap-2 items-center mb-6">
        <div class="flex items-center bg-gray-50 rounded-2xl p-1 gap-1">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Seated', 'cancelled' => 'Cancelled'] as $val => $label)
                <a href="?status={{ $val }}" 
                   class="px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all {{ request('status', 'all') == $val ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        
        <div class="flex-1 min-w-[200px] relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
            <input type="text" placeholder="Search guest name or phone..." 
                   class="w-full pl-11 pr-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 text-sm font-medium">
        </div>
    </div>

    {{-- Main Inventory Table --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                    <th class="px-8 py-6">Guest Detail</th>
                    <th class="px-6 py-6">Timing</th>
                    <th class="px-6 py-6 text-center">Party</th>
                    <th class="px-6 py-6">Table Info</th>
                    <th class="px-6 py-6">Status Control</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($reservations as $res)
                <tr class="group hover:bg-orange-50/10 transition-all">
                    {{-- Guest Information --}}
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 group-hover:from-orange-500 group-hover:to-orange-600 group-hover:text-white transition-all duration-500">
                                <span class="font-black text-xs uppercase">{{ substr($res->customer_name, 0, 2) }}</span>
                            </div>
                            <div>
                                <p class="font-black text-gray-900 leading-tight tracking-tight uppercase text-sm">{{ $res->customer_name }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] font-bold text-gray-400 group-hover:text-orange-600/60">{{ $res->customer_phone }}</span>
                                    @if($res->special_requests)
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" title="Has Special Request"></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Schedule with Context --}}
                    <td class="px-6 py-5">
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-gray-800">{{ $res->reservation_date->format('M d, Y') }}</span>
                            <span class="text-[11px] font-bold text-orange-500 bg-orange-50 self-start px-2 py-0.5 rounded-md mt-1">
                                <i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($res->reservation_time)->format('h:i A') }}
                            </span>
                        </div>
                    </td>

                    {{-- Party Size --}}
                    <td class="px-6 py-5">
                        <div class="flex flex-col items-center">
                            <span class="text-lg font-black text-gray-900 leading-none">{{ $res->guests }}</span>
                            <span class="text-[9px] font-black text-gray-400 uppercase mt-1 tracking-widest">Covers</span>
                        </div>
                    </td>

                    {{-- Table Allocation --}}
                    <td class="px-6 py-5">
                        @if($res->table)
                            <div class="flex items-center gap-2 text-gray-700 font-bold text-xs bg-gray-100 px-3 py-2 rounded-xl w-fit">
                                <i class="fas fa-chair opacity-40"></i>
                                <span>{{ $res->table->name }}</span>
                            </div>
                        @else
                            <button class="text-[10px] font-black uppercase tracking-widest text-orange-600 bg-orange-50 px-3 py-2 rounded-xl hover:bg-orange-100 transition-colors flex items-center gap-2">
                                <i class="fas fa-plus-circle"></i> Assign Table
                            </button>
                        @endif
                    </td>

                    {{-- Status Dropdown --}}
                    <td class="px-6 py-5">
                        <form action="{{ route('admin.reservations.update-status', $res) }}" method="POST">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" 
                                    class="text-[10px] font-black uppercase tracking-widest rounded-xl border-none px-4 py-2.5 focus:ring-0 cursor-pointer shadow-sm
                                    {{ $res->status == 'confirmed' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                    {{ $res->status == 'pending' ? 'bg-amber-50 text-amber-600' : '' }}
                                    {{ $res->status == 'cancelled' ? 'bg-rose-50 text-rose-600' : '' }}
                                    {{ $res->status == 'completed' ? 'bg-blue-50 text-blue-600' : '' }}">
                                @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                                    <option value="{{ $st }}" @selected($res->status == $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>

                    {{-- Action Icons --}}
                    <td class="px-8 py-5 text-right">
                        <div class="flex justify-end items-center gap-2">
                            @if($res->special_requests)
                                <div class="relative group/note">
                                    <button class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-50 text-blue-500 hover:bg-blue-100 transition-all">
                                        <i class="fas fa-sticky-note text-sm"></i>
                                    </button>
                                    <div class="absolute right-0 bottom-full mb-3 w-64 p-4 bg-gray-900 text-white rounded-2xl opacity-0 invisible group-hover/note:opacity-100 group-hover/note:visible transition-all z-20 shadow-2xl text-left">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-blue-400 mb-2">Guest Note</p>
                                        <p class="text-xs leading-relaxed font-medium text-gray-200">{{ $res->special_requests }}</p>
                                        <div class="absolute top-full right-4 border-8 border-transparent border-t-gray-900"></div>
                                    </div>
                                </div>
                            @endif
                            <button class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-400 hover:bg-gray-100 transition-all">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-32 text-center">
                        <div class="flex flex-col items-center opacity-20">
                            <i class="fas fa-calendar-alt text-6xl mb-4"></i>
                            <p class="font-black uppercase tracking-[0.2em]">Silence in the Room</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($reservations->hasPages())
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection