@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 left-0 w-full h-64 bg-slate-900"></div>
    <div class="absolute top-40 left-1/2 -translate-x-1/2 w-[1000px] h-[1000px] bg-orange-500/5 rounded-full blur-3xl"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-orange-500 rounded-3xl shadow-xl shadow-orange-500/20 mb-6 rotate-3 hover:rotate-0 transition-transform duration-300">
                <i class="fas fa-utensils text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white tracking-tighter">Welcome back</h2>
            <p class="mt-2 text-slate-400 font-medium">Please enter your details to sign in.</p>
        </div>

        <div class="bg-white py-10 px-6 shadow-2xl shadow-slate-200/50 sm:rounded-[2.5rem] sm:px-12 border border-slate-100">
            
            {{-- Unified Error Display --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl animate-shake">
                    <div class="flex items-center mb-1">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        <span class="text-xs font-black uppercase tracking-widest text-red-700">Login Failed</span>
                    </div>
                    <ul class="text-sm text-red-600 font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-7">
                @csrf

                {{-- Email Input --}}
                <div class="space-y-1">
                    <label for="email" class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">
                        Email Address
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="chef@example.com"
                            class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="space-y-1">
                    <div class="flex justify-between items-end mb-1">
                        <label for="password" class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-black uppercase tracking-widest text-orange-500 hover:text-orange-600">
                                Forgot?
                            </a>
                        @endif
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input id="password" type="password" name="password" required
                            placeholder="••••••••"
                            class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none">
                    </div>
                </div>

                {{-- Remember & Register --}}
                <div class="flex items-center justify-between px-1">
                    <label class="relative flex items-center group cursor-pointer">
                        <input type="checkbox" name="remember" class="peer h-5 w-5 cursor-pointer appearance-none rounded-lg border-2 border-slate-200 bg-slate-50 checked:bg-orange-500 checked:border-orange-500 transition-all">
                        <i class="fas fa-check absolute scale-0 peer-checked:scale-100 text-[10px] text-white left-1 transition-transform"></i>
                        <span class="ml-3 text-sm font-bold text-slate-500 group-hover:text-slate-700 transition-colors">Remember me</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-5 px-4 rounded-2xl bg-slate-900 text-white text-sm font-black uppercase tracking-[0.2em] hover:bg-orange-500 hover:shadow-xl hover:shadow-orange-200 transition-all duration-300 active:scale-95">
                        Sign In <i class="fas fa-arrow-right ml-3 mt-0.5"></i>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <p class="text-sm font-bold text-slate-400">
                    New to our table? 
                    <a href="{{ route('register') }}" class="text-orange-500 hover:text-orange-600 ml-1">Create an account</a>
                </p>
            </div>
        </div>

        <!-- {{-- Demo Access - Styled as a subtle information card --}}
        <div class="mt-8 bg-slate-900/5 backdrop-blur-sm rounded-3xl p-6 border border-slate-200/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fas fa-key text-orange-500 text-xs"></i>
                </div>
                <h4 class="text-xs font-black uppercase tracking-widest text-slate-600">Quick Demo Access</h4>
            </div>
            <div class="grid grid-cols-1 gap-3">
                <div class="flex justify-between items-center bg-white/50 p-3 rounded-xl border border-white">
                    <span class="text-[11px] font-bold text-slate-500 italic">Admin Role</span>
                    <code class="text-[10px] font-black text-slate-900 bg-orange-100 px-2 py-0.5 rounded">admin@restaurant.com</code>
                </div>
                <div class="flex justify-between items-center bg-white/50 p-3 rounded-xl border border-white">
                    <span class="text-[11px] font-bold text-slate-500 italic">Staff Role</span>
                    <code class="text-[10px] font-black text-slate-900 bg-slate-200 px-2 py-0.5 rounded">staff@restaurant.com</code>
                </div>
            </div>
        </div> -->
    </div>
</div>


@endsection