@extends('layouts.app')
@section('title', 'Exquisite Dining & Effortless Ordering')

@section('content')
{{-- Hero Section: The "First Impression" --}}
<section class="relative bg-[#0f172a] overflow-hidden text-white border-b border-white/5">
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[600px] h-[600px] bg-orange-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[400px] h-[400px] bg-blue-500/10 rounded-full blur-[100px]"></div>

    <div class="max-w-7xl mx-auto px-4 py-20 lg:py-32 relative z-10">
        <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-[1.1fr,0.9fr]">
            <div class="space-y-8">
                <div class="inline-flex items-center rounded-full border border-orange-400/30 bg-orange-400/10 px-4 py-2 text-xs font-black uppercase tracking-[0.3em] text-orange-300">
                    <span class="relative flex h-2 w-2 mr-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                    </span>
                    Now Accepting Reservations
                </div>

                <h1 class="text-6xl font-black leading-[1.1] lg:text-7xl tracking-tighter">
                    Dining that feels <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-200">extraordinary.</span>
                </h1>

                <p class="max-w-xl text-lg leading-relaxed text-slate-400 font-medium">
                    Experience a new era of dining. Browse our visual menu, discover chef-curated masterpieces, and secure your table with a single click.
                </p>

                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('menu.index') }}" class="group relative rounded-full bg-orange-500 px-10 py-5 text-lg font-black text-white transition-all hover:bg-orange-600 hover:shadow-[0_0_30px_rgba(249,115,22,0.4)]">
                        <i class="fas fa-utensils mr-3 transition-transform group-hover:rotate-12"></i> Explore Menu
                    </a>
                    <a href="{{ route('reservations.create') }}" class="rounded-full border border-white/20 bg-white/5 px-10 py-5 text-lg font-black text-white backdrop-blur-sm transition-all hover:bg-white hover:text-slate-900">
                        Book a Table
                    </a>
                </div>

                {{-- Dynamic Stats --}}
                <div class="pt-10 grid grid-cols-3 gap-6 border-t border-white/10">
                    <div>
                        <p class="text-3xl font-black text-white tracking-tighter">{{ $featuredItems->count() }}+</p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1">Signature Dishes</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-white tracking-tighter">4.9/5</p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1">Guest Rating</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-white tracking-tighter">15min</p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1 text-nowrap">Avg. Prep Time</p>
                    </div>
                </div>
            </div>

            {{-- Hero Visual --}}
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-orange-500 to-amber-500 rounded-[3rem] blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                <div class="relative overflow-hidden rounded-[2.8rem] border border-white/10 bg-slate-900 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200&h=1400&fit=crop"
                        alt="Gourmet Plating"
                        class="h-[500px] w-full object-cover transition duration-700 group-hover:scale-105 md:h-[650px]">

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>

                    <div class="absolute bottom-8 left-8 right-8">
                        <div class="glass-effect rounded-[2rem] p-6 border border-white/10 backdrop-blur-md bg-white/5">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-orange-500 flex items-center justify-center shrink-0">
                                    <i class="fas fa-crown text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-orange-400">Chef's Choice</p>
                                    <h3 class="text-xl font-bold text-white">Pan-Seared Sea Bass</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- How It Works Section --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-orange-500 mb-4">Our Process</h2>
            <p class="text-4xl font-black text-slate-900 tracking-tighter lg:text-5xl">As simple as a click.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach([
            ['icon' => 'fa-search', 'title' => 'Browse', 'desc' => 'Explore our visually-led menu and seasonal specials.'],
            ['icon' => 'fa-shopping-bag', 'title' => 'Order', 'desc' => 'Customize your meal and order for pickup or dine-in.'],
            ['icon' => 'fa-utensils', 'title' => 'Enjoy', 'desc' => 'Receive your freshly prepared meal and savor the moment.']
            ] as $step)
            <div class="text-center group">
                <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 border border-gray-100 transition-all group-hover:bg-orange-500 group-hover:text-white group-hover:scale-110">
                    <i class="fas {{ $step['icon'] }} text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-3">{{ $step['title'] }}</h3>
                <p class="text-slate-500 font-medium leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Items: "The Gallery" --}}
<section class="bg-slate-50 py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="mb-16 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div>
                <h2 class="text-xs font-black uppercase tracking-[0.3em] text-orange-600 mb-3">Today's Specials</h2>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter">Most Loved Dishes</h3>
            </div>
            <a href="{{ route('menu.index') }}" class="group text-sm font-black uppercase tracking-widest text-slate-900 flex items-center gap-2 hover:text-orange-600 transition">
                View Entire Menu <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredItems as $item)
            <div class="group bg-white rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500">
                {{-- Image with Quick Add --}}
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $item->image_url }}"
                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">

                    <div class="absolute top-5 left-5">
                        <span class="bg-white/90 backdrop-blur-md text-slate-900 text-[10px] font-black px-3 py-1.5 rounded-full shadow-sm uppercase tracking-tighter">
                            Featured
                        </span>
                    </div>

                    {{-- Price Tag Overlay --}}
                    <div class="absolute bottom-5 right-5">
                        <span class="bg-gray-900 text-white px-4 py-2 rounded-2xl font-black text-lg tracking-tighter shadow-xl">
                            ${{ number_format($item->price, 2) }}
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="mb-4">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">{{ $item->category?->name ?? 'Uncategorized' }}</p>
                        <h4 class="text-xl font-black text-slate-900 leading-tight">{{ $item->name }}</h4>
                    </div>

                    <p class="text-sm text-slate-500 font-medium leading-relaxed mb-6 line-clamp-2">
                        {{ $item->description ?: 'A signature culinary masterpiece, prepared fresh with seasonal ingredients.' }}
                    </p>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                        <span class="text-xs font-bold text-slate-400">
                            <i class="fas fa-clock mr-2"></i>{{ $item->preparation_time }} MIN
                        </span>

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                class="group flex items-center gap-2 px-6 py-2.5 rounded-full bg-gray-900 text-white text-xs font-black uppercase tracking-widest transition-all hover:bg-orange-500 hover:shadow-xl hover:shadow-orange-200 active:scale-95">
                                <i class="fas fa-plus transition-transform group-hover:rotate-90"></i>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
