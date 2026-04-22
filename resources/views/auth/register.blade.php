@extends('layouts.app')
@section('title', 'Join Our Table')

@section('content')
<div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    
    {{-- Decorative Background Elements (Consistent with Login) --}}
    <div class="absolute top-0 left-0 w-full h-80 bg-slate-900"></div>
    <div class="absolute top-40 left-1/2 -translate-x-1/2 w-[1200px] h-[1200px] bg-orange-500/5 rounded-full blur-3xl"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-2xl relative z-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-3xl shadow-xl mb-6 -rotate-3 hover:rotate-0 transition-transform duration-300">
                <i class="fas fa-user-plus text-orange-500 text-3xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white tracking-tighter">Create an Account</h2>
            <p class="mt-2 text-slate-400 font-medium">Join us for exclusive deals and faster checkout.</p>
        </div>

        <div class="bg-white py-10 px-6 shadow-2xl shadow-slate-200/50 sm:rounded-[3rem] sm:px-12 border border-slate-100">
            
            {{-- Error Handling --}}
            @if($errors->any())
                <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-2xl animate-shake">
                    <div class="flex items-center mb-1">
                        <i class="fas fa-circle-exclamation text-red-500 mr-2"></i>
                        <span class="text-xs font-black uppercase tracking-widest text-red-700">Please fix the following:</span>
                    </div>
                    <ul class="text-sm text-red-600 font-medium list-none">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name Input --}}
                    <div class="space-y-1">
                        <label class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Full Name</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe"
                                class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                        </div>
                    </div>

                    {{-- Email Input --}}
                    <div class="space-y-1">
                        <label class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com"
                                class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                        </div>
                    </div>

                    {{-- Password Input --}}
                    <div class="space-y-1">
                        <label class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                            </div>
                            <input type="password" name="password" required placeholder="••••••••"
                                class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                        </div>
                    </div>

                    {{-- Confirm Password Input --}}
                    <div class="space-y-1">
                        <label class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Confirm Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-shield-check text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                            </div>
                            <input type="password" name="password_confirmation" required placeholder="••••••••"
                                class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-5 px-4 rounded-2xl bg-slate-900 text-white text-sm font-black uppercase tracking-[0.2em] hover:bg-orange-500 hover:shadow-xl hover:shadow-orange-200 transition-all duration-300 active:scale-95">
                        Create Account <i class="fas fa-arrow-right ml-3 mt-0.5"></i>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <p class="text-sm font-bold text-slate-400">
                    Already part of the family? 
                    <a href="{{ route('login') }}" class="text-orange-500 hover:text-orange-600 ml-1">Log in here</a>
                </p>
            </div>
        </div>

        {{-- Trust Badges --}}
        <div class="mt-10 flex justify-center gap-8 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
            <div class="flex items-center gap-2">
                <i class="fas fa-shield-halved text-slate-400"></i>
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">Secure SSL</span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-cookie-bite text-slate-400"></i>
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">Privacy First</span>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    .animate-shake { animation: shake 0.4s ease-in-out; }
</style>
@endsection