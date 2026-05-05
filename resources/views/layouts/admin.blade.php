<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ config('app.name', 'Admin') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        orange: { 500: '#FF6B00', 600: '#E66000' },
                        dark: { 900: '#0A0A0A', 800: '#171717', 700: '#262626' }
                    }
                }
            }
        }
    </script>
    
    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
    </style>
</head>
<body class="bg-[#F8F9FA] antialiased text-gray-900" x-data="{ sidebarOpen: true }">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside 
            :class="sidebarOpen ? 'w-72' : 'w-24'" 
            class="bg-dark-900 text-white transition-all duration-500 ease-in-out flex-shrink-0 flex flex-col sticky top-0 h-screen z-50">
            
            <div class="p-6 flex items-center justify-between">
                <div class="flex items-center gap-3 overflow-hidden" x-show="sidebarOpen" x-transition:enter="transition delay-200 duration-300 opacity-0" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30">
                        <i class="fas fa-utensils text-white text-lg"></i>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight whitespace-nowrap">Dashboard</span>
                </div>
                <button @click="sidebarOpen = !sidebarOpen" class="w-10 h-10 rounded-lg flex items-center justify-center text-gray-400 hover:bg-dark-700 transition-colors">
                    <i class="fas" :class="sidebarOpen ? 'fa-indent' : 'fa-outdent'"></i>
                </button>
            </div>

            <nav class="flex-1 px-4 mt-4 space-y-1 overflow-y-auto overflow-x-hidden">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'icon' => 'fa-grid-2', 'label' => 'Overview', 'fa_icon' => 'fa-tachometer-alt'],
                        ['route' => 'admin.orders.index', 'icon' => 'fa-receipt', 'label' => 'Live Orders', 'fa_icon' => 'fa-receipt'],
                        ['route' => 'admin.kitchen', 'icon' => 'fa-fire', 'label' => 'Kitchen ', 'fa_icon' => 'fa-fire'],
                        ['route' => 'admin.menu-items.index', 'icon' => 'fa-hamburger', 'label' => 'Menu Categories', 'fa_icon' => 'fa-hamburger'],
                        ['route' => 'admin.categories.index', 'icon' => 'fa-th-large', 'label' => 'Categories', 'fa_icon' => 'fa-th-large'],
                        ['route' => 'admin.reservations.index', 'icon' => 'fa-calendar', 'label' => 'Bookings', 'fa_icon' => 'fa-calendar-alt'],
                        ['route' => 'admin.settings.index', 'icon' => 'fa-cog', 'label' => 'Settings', 'fa_icon' => 'fa-cog'],
                    ];
                @endphp

                @foreach($links as $link)
                    @php $isActive = request()->routeIs($link['route'].'*'); @endphp
                    <a href="{{ route($link['route']) }}" 
                       class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ $isActive ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-400 hover:bg-dark-800 hover:text-white' }}">
                        <div class="w-8 flex justify-center">
                            <i class="fas {{ $link['fa_icon'] }} text-lg transition-transform group-hover:scale-110"></i>
                        </div>
                        <span class="ml-4 font-bold text-sm tracking-wide transition-all duration-300" 
                              :class="sidebarOpen ? 'opacity-100' : 'opacity-0 invisible'">
                            {{ $link['label'] }}
                        </span>
                    </a>
                @endforeach

                <div class="pt-8 pb-4">
                    <div class="h-px bg-dark-700 mx-4 mb-4" x-show="sidebarOpen"></div>
                    
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 text-gray-500 hover:text-orange-500 transition-colors">
                        <div class="w-8 flex justify-center"><i class="fas fa-external-link-alt"></i></div>
                        <span class="ml-4 font-bold text-xs uppercase tracking-widest" x-show="sidebarOpen">Live Front-End</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-3 text-gray-500 hover:text-rose-500 transition-colors">
                            <div class="w-8 flex justify-center"><i class="fas fa-power-off"></i></div>
                            <span class="ml-4 font-bold text-xs uppercase tracking-widest" x-show="sidebarOpen">Terminate Session</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 px-8 py-4 flex items-center justify-between border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <h1 class="text-xl font-black text-dark-900 tracking-tight">@yield('title')</h1>
                </div>

                <div class="flex items-center gap-6">
                    <!-- <button class="text-gray-400 hover:text-orange-500 transition-colors relative">
                        <i class="far fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-orange-500 border-2 border-white rounded-full text-[10px] text-white flex items-center justify-center font-bold">3</span>
                    </button> -->
                    
                    <div class="h-8 w-px bg-gray-100"></div>

                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-black text-dark-900 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-bold text-orange-500 uppercase tracking-widest mt-1">{{ auth()->user()->role }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center text-dark-900 font-bold overflow-hidden shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=F3F4F6&color=111827&bold=true" alt="User">
                        </div>
                    </div>
                </div>
            </header>

            @if(session('success'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-y-4 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed bottom-8 right-8 z-[60] bg-dark-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 border border-dark-700"
                 x-cloak>
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check text-xs"></i>
                </div>
                <p class="text-sm font-bold tracking-tight">{{ session('success') }}</p>
                <button @click="show = false" class="ml-4 text-gray-500 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            @endif

            <main class="flex-1 p-8">
                <div class="max-w-[1600px] mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>