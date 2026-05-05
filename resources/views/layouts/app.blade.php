<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Delicious Bites') - Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .food-gradient { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .hero-gradient { background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%); }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- Navigation --}}
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <i class="fas fa-utensils text-2xl text-orange-500"></i>
                        <span class="text-xl font-bold text-gray-800">Delicious Bites</span>
                    </a>
                    <div class="hidden md:flex ml-10 space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-orange-500 font-medium transition {{ request()->routeIs('home') ? 'text-orange-500' : '' }}">Home</a>
                        <a href="{{ route('menu.index') }}" class="text-gray-700 hover:text-orange-500 font-medium transition {{ request()->routeIs('menu.*') ? 'text-orange-500' : '' }}">Menu</a>
                        <a href="{{ route('reservations.create') }}" class="text-gray-700 hover:text-orange-500 font-medium transition {{ request()->routeIs('reservations.*') ? 'text-orange-500' : '' }}">Reservations</a>
                        @auth
                            <a href="{{ route('orders.my-orders') }}" class="text-gray-700 hover:text-orange-500 font-medium transition">My Orders</a>
                        @endauth
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-orange-500 transition">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        @php $cartCount = app(\App\Services\CartService::class)->getItemCount(); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-orange-500">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @if(auth()->user()->isStaff())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                    </a>
                                @endif
                                <a href="{{ route('orders.my-orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-receipt mr-2"></i> My Orders
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-500 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-utensils text-2xl text-orange-500"></i>
                        <span class="text-xl font-bold">Delicious Bites</span>
                    </div>
                    <p class="text-gray-400">Experience the finest dining with our carefully crafted menu and warm hospitality.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('menu.index') }}" class="text-gray-400 hover:text-orange-500">Our Menu</a></li>
                        <li><a href="{{ route('reservations.create') }}" class="text-gray-400 hover:text-orange-500">Reservations</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-gray-400 hover:text-orange-500">Order Now</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Opening Hours</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>Mon - Fri: 11:00 AM - 10:00 PM</li>
                        <li>Saturday: 10:00 AM - 11:00 PM</li>
                        <li>Sunday: 10:00 AM - 9:00 PM</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-map-marker-alt mr-2 text-orange-500"></i> 1144 Restaurant Street, City</li>
                        <li><i class="fas fa-phone mr-2 text-orange-500"></i> 0884335629</li>
                        <li><i class="fas fa-envelope mr-2 text-orange-500"></i> nam1144@gmail.com</li>
                    </ul>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-orange-500"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-orange-500"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-orange-500"><i class="fab fa-twitter text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Delicious Bites. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>