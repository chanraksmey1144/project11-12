@extends('layouts.app')
@section('title', 'Booking Confirmed')

@section('content')
<div class="bg-gray-50 min-h-screen py-20">
    <div class="max-w-xl mx-auto px-4">
        {{-- Success Message --}}
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                <i class="fas fa-check text-3xl text-emerald-600"></i>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter mb-2">Reservation Secured!</h1>
            <p class="text-gray-500 font-medium italic">Check your email for your digital invitation.</p>
        </div>

        {{-- Digital Ticket --}}
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100">
            {{-- Ticket Header --}}
            <div class="bg-gray-900 p-8 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="grid grid-cols-6 gap-2 rotate-12">
                        @for($i=0; $i<12; $i++) <i class="fas fa-utensils text-white text-4xl"></i> @endfor
                    </div>
                </div>
                <p class="relative z-10 text-orange-400 font-black text-xs uppercase tracking-[0.4em] mb-2">Confirmed Table</p>
                <h2 class="relative z-10 text-white text-3xl font-black tracking-tighter">Reservation #RSV-{{ $reservation->id + 1000 }}</h2>
            </div>

            {{-- Perforated Line Decoration --}}
            <div class="relative h-4 flex items-center">
                <div class="absolute left-0 -translate-x-1/2 w-8 h-8 bg-gray-50 rounded-full"></div>
                <div class="flex-1 border-t-2 border-dashed border-gray-100 mx-4"></div>
                <div class="absolute right-0 translate-x-1/2 w-8 h-8 bg-gray-50 rounded-full"></div>
            </div>

            {{-- Ticket Body --}}
            <div class="p-10 space-y-8">
                <div class="grid grid-cols-2 gap-y-8">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Guest Name</p>
                        <p class="text-lg font-black text-gray-900">{{ $reservation->customer_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Party Size</p>
                        <p class="text-lg font-black text-gray-900">{{ $reservation->guests }} People</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Date</p>
                        <p class="text-lg font-black text-gray-900">{{ $reservation->reservation_date->format('l, M j') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Time</p>
                        <p class="text-lg font-black text-gray-900">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('h:i A') }}</p>
                    </div>
                </div>

                @if($reservation->special_requests)
                <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100 italic">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 not-italic">Special Requests</p>
                    <p class="text-sm text-gray-600 font-medium">"{{ $reservation->special_requests }}"</p>
                </div>
                @endif

                <div class="flex items-center justify-between pt-4">
                    <span class="px-4 py-2 bg-amber-50 text-amber-700 rounded-xl text-xs font-black uppercase tracking-widest border border-amber-100">
                        <i class="fas fa-spinner fa-spin mr-2"></i> {{ $reservation->status }}
                    </span>
                    <button onclick="window.print()" class="text-gray-400 hover:text-gray-900 transition-colors">
                        <i class="fas fa-print text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center flex flex-col gap-4">
            <a href="{{ route('menu.index') }}" class="font-black text-orange-600 hover:text-orange-700 uppercase tracking-widest text-xs">
                Browse our Menu while you wait <i class="fas fa-arrow-right ml-2"></i>
            </a>
            <a href="/" class="text-gray-400 font-bold text-sm">Return Home</a>
        </div>
    </div>
</div>

<style>
    @media print {
        nav, footer, .text-center.mb-12, .mt-12 { display: none; }
        body { background: white; }
        .bg-gray-50 { background: white !important; padding: 0; }
        .relative.bg-white { border: none !important; box-shadow: none !important; }
    }
</style>
@endsection