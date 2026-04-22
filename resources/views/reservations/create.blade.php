@extends('layouts.app')
@section('title', 'Reserve Your Table')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    {{-- Decorative Header --}}
    <div class="relative bg-gray-900 py-24 overflow-hidden">
        <!-- <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7ed9d42339?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Restaurant Interior">
        </div> -->
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-[0.3em] text-orange-400 uppercase bg-orange-400/10 rounded-full border border-orange-400/20">
                Secure Your Spot
            </span>
            <h1 class="text-5xl md:text-6xl font-black text-white mb-4 tracking-tighter">Reserve a Table</h1>
            <p class="text-gray-400 text-lg max-w-xl mx-auto font-medium">Join us for an unforgettable culinary journey. Simply fill in the details below.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-16 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 overflow-hidden border border-gray-100">
            <div class="flex flex-col lg:flex-row">
                
                {{-- Side Info --}}
                <div class="lg:w-1/3 bg-gray-900 p-10 text-white flex flex-col justify-between ">
                    <div>
                        <h3 class="text-2xl font-black tracking-tighter mb-6">Booking <br>Information</h3>
                        <ul class="space-y-6">
                            <li class="flex gap-4">
                                <i class="fas fa-check-circle text-orange-200 mt-1"></i>
                                <p class="text-sm font-bold opacity-90 leading-relaxed">Instant confirmation for parties up to 10.</p>
                            </li>
                            <li class="flex gap-4">
                                <i class="fas fa-check-circle text-orange-200 mt-1"></i>
                                <p class="text-sm font-bold opacity-90 leading-relaxed">Special requests honored based on availability.</p>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-12 pt-8 border-t border-orange-400/50">
                        <p class="text-[10px] font-black uppercase tracking-widest mb-2 opacity-70">Need Help?</p>
                        <p class="text-lg font-black">+1 (555) 123-4567</p>
                    </div>
                </div>

                {{-- Form Content --}}
                <div class="lg:w-2/3 p-10 lg:p-14">
                    <form action="{{ route('reservations.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Section: Contact --}}
                            <div class="md:col-span-2">
                                <h4 class="text-xs font-black uppercase tracking-widest text-orange-500 mb-4">1. Guest Details</h4>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Full Name</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800">
                                @error('customer_name') <p class="text-red-500 text-[10px] font-bold mt-1 uppercase italic">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Phone Number</label>
                                <input type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800">
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Email Address</label>
                                <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800">
                            </div>

                            {{-- Section: Date & Time --}}
                            <div class="md:col-span-2 mt-4">
                                <h4 class="text-xs font-black uppercase tracking-widest text-orange-500 mb-4">2. The Experience</h4>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Date</label>
                                <input type="date" name="reservation_date" value="{{ old('reservation_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Time</label>
                                <select name="reservation_time" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800 appearance-none">
                                    @for($h = 11; $h <= 21; $h++)
                                        @foreach(['00', '30'] as $m)
                                            <option value="{{ sprintf('%02d:%s', $h, $m) }}">{{ sprintf('%02d:%s', $h > 12 ? $h - 12 : $h, $m) }} {{ $h >= 12 ? 'PM' : 'AM' }}</option>
                                        @endforeach
                                    @endfor
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Guests</label>
                                <input type="number" name="guests" value="{{ old('guests', 2) }}" min="1" max="20" required 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-bold text-gray-800">
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-[11px] font-black text-gray-400 uppercase tracking-wider ml-1">Special Requests</label>
                                <textarea name="special_requests" rows="3" placeholder="Birthdays, anniversaries, or dietary needs..." 
                                    class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all font-medium italic text-gray-600">{{ old('special_requests') }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="w-full group bg-gray-900 text-white py-6 rounded-3xl font-black text-lg uppercase tracking-widest hover:bg-orange-500 transition-all shadow-xl active:scale-95">
                            Confirm Reservation <i class="fas fa-arrow-right ml-3 transition-transform group-hover:translate-x-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection