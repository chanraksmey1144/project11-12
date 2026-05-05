@extends('layouts.app')
@section('title', 'Resturant Ordering System')

@section('content')
@php
    $heroEyebrow = $settings['home_hero_eyebrow'] ?? 'Now Accepting Reservations';
    $heroTitle = $settings['home_hero_title'] ?? 'Dining that';
    $heroHighlight = $settings['home_hero_highlight'] ?? 'feels magic.';
    $heroDescription = $settings['home_hero_description'] ?? ($settings['site_tagline'] ?? 'Experience a new era of gastronomy. Browse our visual menu, discover chef-curated masterpieces, and secure your table with a single touch.');
    $homeSpecialLabel = $settings['home_special_label'] ?? 'Weekly Special';
    $homeSpecialTitle = $settings['home_special_title'] ?? 'Pan-Seared Sea Bass';
@endphp

{{-- 1. HERO SECTION: The "Awe" Factor --}}
<section class="relative bg-[#020617] overflow-hidden text-white">
    {{-- Ambient Background Glows --}}
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[700px] h-[700px] bg-orange-500/10 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-6 py-24 lg:py-32 relative z-10">
        <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-[1.1fr,0.9fr]">
            {{-- Text Content --}}
            <div class="space-y-10">
                <div class="inline-flex items-center rounded-full border border-orange-400/20 bg-orange-400/5 px-4 py-2 text-[10px] font-black uppercase tracking-[0.4em] text-orange-400 shadow-inner">
                    <span class="relative flex h-2 w-2 mr-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                    </span>
                    {{ $heroEyebrow }}
                </div>
                <h1 class="text-6xl font-black leading-[1.05] lg:text-8xl tracking-tighter italic">
                    {{ $heroTitle }} <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-br from-orange-400 via-amber-200 to-orange-500">
                        {{ $heroHighlight }}
                    </span>
                </h1>

                <p class="max-w-xl text-lg leading-relaxed text-slate-400 font-medium">
                    {{ $heroDescription }}
                </p>

                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('menu.index') }}" class="group relative rounded-2xl bg-orange-500 px-10 py-5 text-lg font-black text-white transition-all hover:bg-orange-600 hover:shadow-[0_20px_50px_rgba(249,115,22,0.3)] hover:-translate-y-1">
                        <i class="fas fa-utensils mr-3 transition-transform group-hover:rotate-12"></i> 
                        Explore Menu
                    </a>
                    <a href="{{ route('reservations.create') }}" class="rounded-2xl border border-white/10 bg-white/5 px-10 py-5 text-lg font-black text-white backdrop-blur-md transition-all hover:bg-white hover:text-slate-900 hover:shadow-xl">
                        Book a Table
                    </a>
                </div>

                {{-- Live Stats --}}
                <div class="pt-10 grid grid-cols-3 gap-8 border-t border-white/5">
                    <div>
                        <p class="text-4xl font-black text-white tracking-tighter">{{ $featuredItems->count() }}</p>
                        <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500 mt-2">Signature Dishes</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-white tracking-tighter">4.9</p>
                        <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500 mt-2">Guest Rating</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-white tracking-tighter">15m</p>
                        <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500 mt-2">Avg Prep Time</p>
                    </div>
                </div>
            </div>

            {{-- Hero Image with Floating Glass Card --}}
            <div class="relative group perspective-1000">
                <div class="absolute -inset-4 bg-gradient-to-r from-orange-500/20 to-amber-500/20 rounded-[3.5rem] blur-2xl opacity-50 group-hover:opacity-80 transition duration-1000"></div>
                <div class="relative overflow-hidden rounded-[3rem] border border-white/10 bg-slate-900 shadow-2xl">
                    <img src="{{ $homeHeroImageUrl }}"
                        alt="Gourmet Plating"
                        class="h-[550px] w-full object-cover transition duration-1000 group-hover:scale-110 md:h-[700px]">

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>

                    {{-- Floating Glass Card --}}
                    <div class="absolute bottom-10 left-10 right-10">
                        <div class="rounded-[2.5rem] p-8 border border-white/20 backdrop-blur-2xl bg-white/10 shadow-2xl saturate-150 transition-transform duration-500 group-hover:-translate-y-2">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/40">
                                    <i class="fas fa-crown text-white text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-orange-400 mb-1">{{ $homeSpecialLabel }}</p>
                                    <h3 class="text-2xl font-black text-white tracking-tight">{{ $homeSpecialTitle }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. FEATURED ITEMS: "The Culinary Gallery" --}}
<section class="bg-slate-50 py-32 relative">
    <div class="max-w-7xl mx-auto px-6">
        
        {{-- Section Header --}}
        <div class="mb-20 flex flex-col md:flex-row md:items-end md:justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-[11px] font-black uppercase tracking-[0.4em] text-orange-600 mb-4 flex items-center gap-3">
                    <span class="w-8 h-[2px] bg-orange-600"></span>
                    Today's Curations
                </h2>
                <h3 class="text-5xl font-black text-slate-900 tracking-tighter">Most Loved Dishes.</h3>
            </div>
            <a href="{{ route('menu.index') }}" class="group inline-flex items-center gap-4 text-sm font-black uppercase tracking-widest text-slate-900 hover:text-orange-600 transition-colors">
                View Entire Menu 
                <span class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center group-hover:border-orange-600 transition-colors">
                    <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                </span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            @forelse($featuredItems as $item)
            <div class="group bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-20px_rgba(0,0,0,0.1)] transition-all duration-500 hover:-translate-y-3">
                
                {{-- Product Image & Overlay --}}
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ $item->image_url }}"
                        class="h-full w-full object-cover transition-transform duration-1000 group-hover:scale-110">

                    {{-- Badges --}}
                    <div class="absolute top-6 left-6 flex flex-col gap-2">
                        <span class="bg-white/90 backdrop-blur-md text-slate-900 text-[10px] font-black px-4 py-2 rounded-full shadow-sm uppercase tracking-widest">
                            Best Seller
                        </span>
                    </div>

                    {{-- Dynamic Price --}}
                    <div class="absolute bottom-6 right-6 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <span class="bg-slate-900 text-white px-5 py-3 rounded-[1.2rem] font-black text-xl tracking-tighter shadow-2xl">
                            ${{ number_format($item->price, 2) }}
                        </span>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-8">
                    <div class="mb-5">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-2">{{ $item->category?->name ?? 'House Special' }}</p>
                        <h4 class="text-2xl font-black text-slate-900 leading-tight tracking-tighter">{{ $item->name }}</h4>
                    </div>

                    <p class="text-sm text-slate-500 font-medium leading-relaxed mb-8 line-clamp-2">
                        {{ $item->description ?: 'Hand-crafted by our head chef using only locally sourced seasonal ingredients.' }}
                    </p>

                    <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                        <div class="flex items-center gap-2 text-slate-400 font-bold text-[11px] uppercase tracking-tighter">
                            <i class="far fa-clock text-orange-400"></i>
                            {{ $item->preparation_time }} Min
                        </div>

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                class="flex items-center gap-3 px-6 py-3 rounded-2xl bg-slate-900 text-white text-[11px] font-black uppercase tracking-widest transition-all hover:bg-orange-500 hover:shadow-lg active:scale-95">
                                <i class="fas fa-plus transition-transform group-hover:rotate-90"></i>
                                <span>Add</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
                {{-- Fallback if no featured items --}}
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 font-bold uppercase tracking-widest">Our chefs are preparing new delights. Check back soon.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 3. PROCESS SECTION: UX Clarity --}}
<section class="py-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto mb-24">
            <h2 class="text-[11px] font-black uppercase tracking-[0.5em] text-orange-500 mb-6">The Journey</h2>
            <p class="text-4xl font-black text-slate-900 tracking-tighter lg:text-5xl leading-[1.1]">
                Gourmet excellence, <br class="hidden md:block"> simplified for you.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 lg:gap-24 relative">
            {{-- Connecting Line (Desktop Only) --}}
            <div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-[2px] border-t-2 border-dashed border-slate-100 z-0"></div>

            @foreach([
                ['icon' => 'fa-search', 'title' => 'Curate', 'desc' => 'Explore our visually-led menu and discover today\'s seasonal specials.'],
                ['icon' => 'fa-shopping-bag', 'title' => 'Reserve', 'desc' => 'Customize your preferences and secure your order for pickup or dine-in.'],
                ['icon' => 'fa-utensils', 'title' => 'Savor', 'desc' => 'Receive your freshly prepared culinary masterpiece and enjoy the moment.']
            ] as $index => $step)
            <div class="text-center group relative z-10">
                {{-- Icon Container --}}
                <div class="relative w-24 h-24 mx-auto mb-10">
                    <div class="w-full h-full bg-white rounded-[2.5rem] flex items-center justify-center border-2 border-slate-50 shadow-sm transition-all duration-700 ease-[cubic-bezier(0.23,1,0.32,1)] group-hover:bg-orange-500 group-hover:border-orange-500 group-hover:scale-110 group-hover:-rotate-6 group-hover:shadow-2xl group-hover:shadow-orange-200">
                        <i class="fas {{ $step['icon'] }} text-3xl text-slate-900 group-hover:text-white transition-colors duration-500" aria-hidden="true"></i>
                    </div>

                    {{-- Step Number Badge --}}
                    <div class="absolute -top-2 -right-2 w-9 h-9 rounded-full bg-slate-900 text-white text-[11px] font-bold flex items-center justify-center border-4 border-white shadow-sm">
                        0{{ $index + 1 }}
                    </div>
                </div>

                {{-- Text Content --}}
                <div class="transform transition-transform duration-500 group-hover:-translate-y-2">
                    <h3 class="text-2xl font-black text-slate-900 mb-4 tracking-tight">
                        {{ $step['title'] }}
                    </h3>
                    <p class="text-slate-500 text-sm md:text-base font-normal leading-relaxed max-w-[280px] mx-auto">
                        {{ $step['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mobile Sticky CTA (UX Perfection) --}}
<div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 md:hidden w-[90%]">
    <a href="{{ route('reservations.create') }}" class="flex items-center justify-center gap-3 w-full bg-slate-900 text-white py-5 rounded-[2rem] font-black uppercase tracking-widest shadow-2xl border border-white/10 backdrop-blur-md">
        <i class="fas fa-calendar-check text-orange-500"></i>
        Book Your Table Now
    </a>
</div>

@endsection

@push('styles')
<style>
    .perspective-1000 {
        perspective: 1000px;
    }
    .line-clamp-2 {
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    /* Optional: Smooth float animation for the active step */
    @keyframes iconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @media (min-width: 768px) {
        .group:hover .group-hover\:scale-110 {
            animation: iconFloat 3s ease-in-out infinite;
        }
    }
</style>
@endpush
