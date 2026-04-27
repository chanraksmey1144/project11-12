@extends('layouts.admin')
@section('title', 'System Configuration')

@section('content')
<div class="max-w-5xl mx-auto" x-data="{ tab: 'identity' }">
    
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Settings</h1>
            <p class="text-gray-500 font-medium">Manage your restaurant's digital presence and core logic.</p>
        </div>
        <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-gray-100 shadow-sm">
            <button @click="tab = 'identity'" :class="tab === 'identity' ? 'bg-orange-500 text-white shadow-md' : 'text-gray-400 hover:text-gray-600'" class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <i class="fas fa-fingerprint mr-2"></i> Identity
            </button>
            <button @click="tab = 'business'" :class="tab === 'business' ? 'bg-orange-500 text-white shadow-md' : 'text-gray-400 hover:text-gray-600'" class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <i class="fas fa-briefcase mr-2"></i> Business
            </button>
        </div>
    </div>

    <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Tab 1: Identity & Branding --}}
                <div x-show="tab === 'identity'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" class="bg-white rounded-[2.5rem] border border-gray-100 p-8 md:p-10 shadow-sm">
                    <h3 class="text-xl font-black text-gray-900 mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center text-sm"><i class="fas fa-paint-brush"></i></span>
                        Branding & Identity
                    </h3>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Restaurant Name</label>
                                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-0 transition-all font-bold text-gray-800">
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Slogan / Tagline</label>
                                <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-0 transition-all font-bold text-gray-800">
                            </div>
                        </div>

                        <div class="p-8 border-2 border-dashed border-gray-100 rounded-[2rem] bg-gray-50/50 group hover:border-orange-200 transition-colors">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center overflow-hidden p-2">
                                    <img src="{{ $logoUrl }}" alt="Restaurant Logo" class="max-h-full object-contain">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-sm">Official Logo</h4>
                                    <p class="text-xs text-gray-400 font-medium mb-3">PNG or SVG with transparent background.</p>
                                    <input type="file" name="logo" class="block w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 transition-all cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 2: Business Logic --}}
                <div x-show="tab === 'business'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" class="bg-white rounded-[2.5rem] border border-gray-100 p-8 md:p-10 shadow-sm" x-cloak>
                    <h3 class="text-xl font-black text-gray-900 mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-sm"><i class="fas fa-cog"></i></span>
                        Operations & Rules
                    </h3>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Contact Phone</label>
                                <input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-0 transition-all font-bold text-gray-800">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Currency Symbol</label>
                                <select name="currency" class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-0 transition-all font-bold text-gray-800">
                                    <option value="$" {{ ($settings['currency'] ?? '') == '$' ? 'selected' : '' }}>USD ($)</option>
                                    <option value="€" {{ ($settings['currency'] ?? '') == '€' ? 'selected' : '' }}>EUR (€)</option>
                                    <option value="£" {{ ($settings['currency'] ?? '') == '£' ? 'selected' : '' }}>GBP (£)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-1">Store Address</label>
                            <textarea name="address" rows="3" class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-orange-500 focus:bg-white focus:ring-0 transition-all font-bold text-gray-800">{{ $settings['address'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-blue-50/50 rounded-3xl border border-blue-100">
                            <div>
                                <label class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-2 block ml-1">Max Table Capacity</label>
                                <input type="number" name="max_party_size" value="{{ $settings['max_party_size'] ?? '10' }}" class="w-full px-6 py-3 bg-white border-none rounded-xl font-black text-blue-900">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-2 block ml-1">Booking Interval (Mins)</label>
                                <input type="number" name="interval" value="{{ $settings['interval'] ?? '30' }}" class="w-full px-6 py-3 bg-white border-none rounded-xl font-black text-blue-900">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-dark-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-gray-200 sticky top-24">
                    <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-orange-500/40">
                        <i class="fas fa-save text-xl"></i>
                    </div>
                    <h3 class="text-xl font-black mb-2">Save Changes</h3>
                    <p class="text-gray-400 text-xs font-medium mb-8 leading-relaxed">System updates are applied immediately across the customer platform and kitchen display.</p>
                    
                    <div id="settings-feedback" class="mb-4" aria-live="polite"></div>

                    <button type="submit" class="w-full bg-white text-dark-900 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-orange-500 hover:text-white transition-all active:scale-95 shadow-xl">
                        Sync Configuration
                    </button>
                    
                    <div class="mt-8 pt-8 border-t border-white/10 flex items-center justify-between text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                        <span>Status: Online</span>
                        <span class="flex h-2 w-2 rounded-full bg-green-500"></span>
                    </div>
                </div>

                <div class="bg-orange-50 rounded-[2rem] p-8 border border-orange-100">
                    <h4 class="text-[10px] font-black text-orange-600 uppercase tracking-[0.2em] mb-4">Quick Tip</h4>
                    <p class="text-xs font-bold text-orange-900 leading-loose opacity-80 italic">"Changing your currency symbol will update all menu pricing displays instantly. Ensure your payment gateway supports the new currency."</p>
                </div>
            </div>

        </div>
    </form>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('settings-form');
    if (!form) return;

    const btn = form.querySelector('button[type="submit"]');
    const feedback = document.getElementById('settings-feedback');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const fd = new FormData(form);
        btn.disabled = true;
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Saving...';
        feedback.innerHTML = '';

        try {
            const tokenEl = form.querySelector('input[name="_token"]');
            const token = tokenEl ? tokenEl.value : '';

            const res = await fetch(form.action, {
                method: form.method || 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: fd
            });

            if (res.ok) {
                const data = await res.json();
                feedback.innerHTML = `<div class="p-3 rounded bg-green-50 text-green-700 font-bold">${data.message ?? 'Settings saved.'}</div>`;
            } else {
                let data = null;
                try { data = await res.json(); } catch (e) { /* ignore */ }
                const msg = data?.message ?? 'Failed to save settings.';
                let errorsHtml = '';
                if (data?.errors) {
                    errorsHtml = '<ul class="mt-2 text-sm text-red-700">' + Object.values(data.errors).flat().map(x => `<li>${x}</li>`).join('') + '</ul>';
                }
                feedback.innerHTML = `<div class="p-3 rounded bg-red-50 text-red-700 font-bold">${msg}${errorsHtml}</div>`;
            }
        } catch (err) {
            feedback.innerHTML = `<div class="p-3 rounded bg-red-50 text-red-700 font-bold">Network error. Please try again.</div>`;
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
});
</script>
@endsection
