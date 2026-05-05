@extends('layouts.admin')
@section('title', 'System Configuration')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8" x-data="settingsManager()" x-cloak>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    <li>Admin</li>
                    <li><i class="fas fa-chevron-right text-[8px] mx-1"></i></li>
                    <li class="text-orange-500">Settings</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">System <span class="text-orange-500">Config</span></h1>
            <p class="text-gray-500 font-medium mt-1">Global parameters for your restaurant ecosystem.</p>
        </div>

        <div class="inline-flex bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 shadow-inner">
            <button type="button" @click="tab = 'home'" 
                :class="tab === 'home' ? 'bg-white text-orange-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'" 
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all duration-200">
                <i class="fas fa-home"></i> Home
            </button>
            <button type="button" @click="tab = 'business'" 
                :class="tab === 'business' ? 'bg-white text-orange-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'" 
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all duration-200">
                <i class="fas fa-briefcase"></i> Business
            </button>
        </div>
    </div>

    <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" @submit.prevent="submitForm" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-8 space-y-6">
                <!-- Tab: Home -->
                <div x-show="tab === 'home'" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-4"
                     class="bg-white rounded-[2.5rem] border border-gray-100 p-8 shadow-xl shadow-gray-200/40">
                    
                    <h3 class="text-xl font-black text-gray-900 mb-10 flex items-center gap-3">
                        <span class="w-10 h-10 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center"><i class="fas fa-house-chimney-window"></i></span>
                        Home Page Hero
                    </h3>

                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="relative group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-orange-500 transition-colors">Small Label</label>
                                <input type="text" name="home_hero_eyebrow" value="{{ $settings['home_hero_eyebrow'] ?? 'Now Accepting Reservations' }}" 
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/5 transition-all font-bold text-gray-800 outline-none">
                            </div>
                            <div class="relative group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-orange-500 transition-colors">Highlighted Text</label>
                                <input type="text" name="home_hero_highlight" value="{{ $settings['home_hero_highlight'] ?? 'feels magic.' }}" 
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/5 transition-all font-bold text-gray-800 outline-none">
                            </div>
                        </div>

                        <div class="relative group">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-orange-500 transition-colors">Main Headline</label>
                            <input type="text" name="home_hero_title" value="{{ $settings['home_hero_title'] ?? 'Dining that' }}" 
                                class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/5 transition-all font-bold text-gray-800 outline-none">
                        </div>

                        <div class="group">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-orange-500">Hero Description</label>
                            <textarea name="home_hero_description" rows="1" class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-orange-500 focus:bg-white transition-all font-bold text-gray-800 outline-none">{{ $settings['home_hero_description'] ?? ($settings['site_tagline'] ?? 'Experience a new era of gastronomy.') }}</textarea>
                        </div>

                        <div class="relative p-1 bg-gradient-to-br from-gray-100 to-white rounded-[2rem] border border-gray-100">
                            <div class="p-8 bg-white/60 backdrop-blur-sm rounded-[1.9rem] flex flex-col md:flex-row items-center gap-8">
                                <div class="relative shrink-0 w-full md:w-56">
                                    <div class="h-40 w-full bg-white rounded-3xl shadow-inner border-2 border-white overflow-hidden">
                                        <template x-if="homeHeroPreview">
                                            <img :src="homeHeroPreview" alt="Home hero preview" class="h-full w-full object-cover">
                                        </template>
                                        <template x-if="!homeHeroPreview">
                                            <div class="h-full w-full bg-gray-100 flex items-center justify-center text-gray-300 text-xs italic">No Image</div>
                                        </template>
                                    </div>
                                    <div class="absolute -bottom-2 -right-2 bg-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                                        <i class="fas fa-image text-[10px]"></i>
                                    </div>
                                </div>
                                <div class="flex-1 text-center md:text-left">
                                    <h4 class="font-black text-gray-900 text-base mb-1">Home For Image</h4>
                                    <p class="text-xs text-gray-400 font-medium mb-4">Landscape JPG, PNG, or WebP. Suggested 1200x1400px.</p>
                                    <input type="file" name="home_hero_image" accept="image/*" @change="previewHomeHeroImage" 
                                        class="block w-full text-xs text-gray-400 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-gray-900 file:text-white hover:file:bg-orange-600 transition-all cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Business -->
                <div x-show="tab === 'business'" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-4"
                     class="bg-white rounded-[2.5rem] border border-gray-100 p-8 shadow-xl shadow-gray-200/40">
                    
                    <h3 class="text-xl font-black text-gray-900 mb-10 flex items-center gap-3">
                        <span class="w-10 h-10 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center"><i class="fas fa-cog"></i></span>
                        Operations & Rules
                    </h3>

                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-blue-500">Contact Phone</label>
                                <input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" 
                                    class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/5 transition-all font-bold text-gray-800 outline-none">
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-blue-500">Currency</label>
                                <select name="currency" class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-blue-500 focus:bg-white transition-all font-bold text-gray-800 outline-none appearance-none">
                                    <option value="$" {{ ($settings['currency'] ?? '') == '$' ? 'selected' : '' }}>USD ($)</option>
                                    <option value="€" {{ ($settings['currency'] ?? '') == '€' ? 'selected' : '' }}>EUR (€)</option>
                                    <option value="៛" {{ ($settings['currency'] ?? '') == '៛' ? 'selected' : '' }}>KHR (៛)</option>
                                </select>
                            </div>
                        </div>

                        <div class="group">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1">Store Email</label>
                            <textarea name="email" rows="1" class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-blue-500 focus:bg-white transition-all font-bold text-gray-800 outline-none">{{ $settings['email'] ?? '' }}</textarea>
                        </div>

                        <div class="group">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 block ml-1">Store Address</label>
                            <textarea name="address" rows="1" class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 rounded-2xl focus:border-blue-500 focus:bg-white transition-all font-bold text-gray-800 outline-none">{{ $settings['address'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-8 bg-blue-50/30 rounded-[2rem] border border-blue-100/50">
                            <div>
                                <label class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-2 block">Max Party Size</label>
                                <input type="number" name="max_party_size" value="{{ $settings['max_party_size'] ?? '10' }}" class="w-full px-6 py-3 bg-white rounded-xl font-black text-blue-900 border-none shadow-sm">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-2 block">Time Interval (Min)</label>
                                <input type="number" name="interval" value="{{ $settings['interval'] ?? '30' }}" class="w-full px-6 py-3 bg-white rounded-xl font-black text-blue-900 border-none shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-gray-400/20 lg:sticky lg:top-24 overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-orange-500/10 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center mb-6 shadow-xl shadow-orange-500/40">
                            <i class="fas fa-cloud-upload-alt text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-black mb-2 tracking-tight">Sync Core</h3>
                        <p class="text-gray-400 text-xs font-medium mb-8 leading-relaxed">Changes propagate to customer apps and POS terminals instantly.</p>
                        
                        <div x-show="message" 
                             x-transition:enter="transition duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             class="mb-6 p-4 rounded-2xl text-xs font-bold"
                             :class="isError ? 'bg-red-500/10 text-red-400 border border-red-500/20' : 'bg-green-500/10 text-green-400 border border-green-500/20'">
                            <div class="flex items-start gap-3">
                                <i class="fas" :class="isError ? 'fa-exclamation-circle' : 'fa-check-circle'"></i>
                                <span x-text="message"></span>
                            </div>
                        </div>

                        <button type="submit" 
                            :disabled="loading"
                            class="group relative w-full bg-white text-gray-900 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] overflow-hidden transition-all active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                <template x-if="loading">
                                    <svg class="animate-spin h-4 w-4 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </template>
                                <span x-text="loading ? 'Applying...' : 'Save Configuration'"></span>
                            </span>
                        </button>
                        
                        <div class="mt-8 pt-8 border-t border-white/5 flex items-center justify-between text-[10px] font-black text-gray-500 uppercase tracking-widest">
                            <div class="flex items-center gap-2">
                                <span class="flex h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span>Engine: v2.4</span>
                            </div>
                            <span>AES-256</span>
                        </div>
                    </div>
                </div>

                <div class="bg-orange-50/50 rounded-[2rem] p-6 border border-orange-100 flex gap-4">
                    <div class="shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-orange-500">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <p class="text-[11px] font-bold text-orange-800/80 leading-relaxed italic">
                        Tip: Ensure your logo has a 2:1 aspect ratio for the best display on the mobile app header.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

<style>
    [x-cloak] { display: none !important; }
    body { background-color: #f8fafc; }
    input::placeholder { color: #cbd5e1; font-weight: 500; }
</style>

<script>
function settingsManager() {
    return {
        tab: 'home', // FIXED: Was 'identity', which didn't match your buttons
        loading: false,
        message: '',
        isError: false,
        // Use optional chaining or defaults to prevent JS errors if variables are null
        homeHeroPreview: @json($homeHeroImageUrl ?? null),

        previewHomeHeroImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            // Revoke old URL to prevent memory leaks
            if (this.homeHeroPreview && this.homeHeroPreview.startsWith('blob:')) {
                URL.revokeObjectURL(this.homeHeroPreview);
            }
            this.homeHeroPreview = URL.createObjectURL(file);
        },

        async submitForm() {
            if(this.loading) return;
            
            this.loading = true;
            this.message = '';
            
            const form = document.getElementById('settings-form');
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    this.isError = false;
                    this.message = data.message || 'Configuration updated successfully.';
                    setTimeout(() => this.message = '', 5000);
                } else {
                    this.isError = true;
                    // Handle Laravel validation errors object if it exists
                    this.message = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Update failed.');
                }
            } catch (err) {
                this.isError = true;
                this.message = 'Connection lost. Check your internet.';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection
