<x-main-layout>
    <div class="py-12 bg-gray-50 min-h-screen relative overflow-hidden" style="background-image: url('{{ asset('images/auth/bg-pattern.png') }}'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Profile Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 mb-8" x-data="{ avatarUrl: null, avatarError: '', bannerClass: 'bg-gray-200', bannerColor: null, pickerOpen: false, pickAvatar(e) { const f = e.target.files[0]; if (!f) return; if (!['image/png','image/jpeg','image/webp'].includes(f.type)) { this.avatarError = 'Please choose a PNG, JPG or WebP image.'; return; } if (f.size > 2 * 1024 * 1024) { this.avatarError = 'Image must be 2 MB or smaller.'; return; } this.avatarError = ''; if (this.avatarUrl) URL.revokeObjectURL(this.avatarUrl); this.avatarUrl = URL.createObjectURL(f); } }">
                <div class="relative">
                    <div class="relative h-24 sm:h-32 lg:h-40 overflow-hidden rounded-t-3xl" :class="bannerClass" :style="bannerColor ? { backgroundColor: bannerColor } : {}">
                            @if(file_exists(public_path('images/products/placeholder.jpg')))
                                <x-ui.img src="{{ asset('images/products/placeholder.jpg') }}" alt="" class="w-full h-full object-cover grayscale opacity-60" />
                            @endif
                    </div>
                    <div class="absolute top-3 right-3 z-20">
                        <button type="button" @click="pickerOpen = !pickerOpen" class="inline-flex items-center gap-2 bg-white/90 text-gray-700 rounded-full px-3 py-1.5 text-sm shadow-sm hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0" aria-label="Change banner color">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                            <span class="hidden sm:inline">Banner color</span>
                        </button>
                        <div x-show="pickerOpen" x-cloak x-transition.opacity.duration.200ms @click.outside="pickerOpen = false" @keydown.escape.window="pickerOpen = false" class="absolute right-0 top-full mt-2 z-30 w-64 max-sm:left-3 max-sm:right-3 max-sm:w-auto rounded-2xl bg-white p-4 shadow-lg border border-gray-100">
                            <p class="text-sm font-semibold text-gray-900 mb-3">Banner color</p>
                            <div class="grid grid-cols-4 gap-2 mb-3">
                                @php
                                    $swatches = [
                                        ['class' => 'bg-gray-200', 'label' => 'Default'],
                                        ['class' => 'bg-gray-800', 'label' => 'Charcoal'],
                                        ['class' => 'bg-brand', 'label' => 'Brand green'],
                                        ['class' => 'bg-emerald-600', 'label' => 'Emerald'],
                                        ['class' => 'bg-sky-600', 'label' => 'Sky'],
                                        ['class' => 'bg-indigo-600', 'label' => 'Indigo'],
                                        ['class' => 'bg-rose-500', 'label' => 'Rose'],
                                        ['class' => 'bg-amber-500', 'label' => 'Amber'],
                                    ];
                                @endphp
                                @foreach($swatches as $swatch)
                                    <button type="button" @click="bannerClass = '{{ $swatch['class'] }}'; bannerColor = null" :class="bannerClass === '{{ $swatch['class'] }}' && bannerColor === null ? 'ring-2 ring-brand ring-offset-2' : ''" class="h-10 w-10 rounded-full {{ $swatch['class'] }}" aria-label="{{ $swatch['label'] }}"></button>
                                @endforeach
                            </div>
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Custom</label>
                                <input type="color" x-model="bannerColor" @input="bannerClass = ''" class="h-10 w-full rounded-lg cursor-pointer border border-gray-200">
                            </div>
                            <button type="button" @click="bannerClass = 'bg-gray-200'; bannerColor = null" class="text-sm text-brand underline-offset-2 hover:underline">Reset</button>
                            <p class="text-xs text-gray-400 mt-2">{{-- TODO(manual): persist banner color with the user profile --}}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
                    <div class="relative -mt-12 sm:-mt-16 shrink-0">
                        <button type="button" @click="$refs.avatarFile.click()" class="relative h-24 w-24 sm:h-28 sm:w-28 rounded-full overflow-hidden border-4 border-white shadow bg-gray-200 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 min-h-[44px] min-w-[44px]" aria-label="Change profile picture" title="Change profile picture">
                            <svg x-show="!avatarUrl" class="h-full w-full text-gray-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <img x-show="avatarUrl" :src="avatarUrl" alt="Profile photo of {{ $user->name ?? '' }}" class="h-full w-full rounded-full object-cover">
                            <span class="absolute inset-0 rounded-full bg-black/50 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-200 motion-reduce:transition-none flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </span>
                        </button>
                        <button type="button" @click="$refs.avatarFile.click()" class="absolute bottom-1 right-1 bg-brand text-white p-1.5 rounded-full shadow hover:bg-brand/90 hover:scale-110 transition motion-reduce:transform-none" aria-label="Change profile picture" title="Change profile picture">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0113.07 4h5.86a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </button>
                        <input type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" x-ref="avatarFile" @change="pickAvatar($event)" tabindex="-1">
                        {{-- TODO(manual): upload the selected file to the backend (ProfileController) and replace avatarUrl with the saved URL --}}
                    </div>
                    <div class="flex-1 pt-2 min-w-0">
                        <h1 class="text-3xl font-bold text-gray-900 break-words">{{ $user->name ?? '' }}</h1>
                        <p class="text-gray-500 font-medium mt-1">{{ $user->age ?? '' }}{{ !empty($user->age) ? ' Years Old' : '' }} &bull; <span class="text-brand font-semibold">{{ $user->status ?? 'Student' }}</span></p>
                        <div class="mt-4">
                            <p class="font-bold text-gray-900">Biography:</p>
                            <p class="text-gray-600 leading-relaxed mt-1 line-clamp-3 sm:line-clamp-none break-words">
                                {{ $user->bio ?? '' }}
                            </p>
                        </div>
                        <p x-show="avatarError" x-text="avatarError" role="alert" class="text-sm text-gray-700 mt-2"></p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">My listings</h2>
                @if (empty($myListings))
                    <x-ui.empty-state title="No listings yet" message="You have not posted any items yet." />
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($myListings as $listing)
                            <x-products.product-card :product="$listing" />
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">My purchases</h2>
                {{-- TODO: backend orders for the purchases section --}}
                <x-ui.empty-state title="No purchases yet" message="Items you buy will appear here." />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Sidebar Navigation --}}
                <aside class="lg:col-span-3 self-start">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 lg:sticky lg:top-24" x-data="toggle" x-init="if (window.matchMedia('(min-width: 1024px)').matches) open = true" @resize.window="if (window.matchMedia('(min-width: 1024px)').matches) open = true">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-lg font-bold text-gray-900">Profile</h2>
                            <button type="button" @click="toggle()" class="lg:hidden p-2 rounded-md hover:bg-gray-100" aria-label="Toggle profile menu">
                                <svg class="w-5 h-5 transition-transform motion-reduce:transform-none" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </div>
                        <div x-show="open" x-cloak class="space-y-4">
                            <nav class="flex flex-col gap-1">
                            @php
                                $profileTabs = [
                                    ['key' => 'settings', 'label' => 'Settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.072 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                                    ['key' => 'purchases', 'label' => 'Purchases', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                                    ['key' => 'notifications', 'label' => 'Notification', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                                    ['key' => 'messages', 'label' => 'Messages', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                                ];
                            @endphp
                            @foreach($profileTabs as $tab)
                                <a href="?tab={{ $tab['key'] }}" aria-current="{{ (request('tab', 'settings') === $tab['key']) ? 'page' : 'false' }}" class="flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-sm transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 {{ (request('tab', 'settings') === $tab['key']) ? 'bg-brand/10 text-brand' : 'text-gray-600 hover:bg-gray-100' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"></path></svg>
                                    {{ $tab['label'] }}
                                </a>
                            @endforeach
                        </nav>

                        @if(request('tab') !== 'messages')
                        <div class="mt-5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">On this Page</p>
                            <div class="flex flex-col gap-1">
                                @if(request('tab') === 'notifications')
                                    @php
                                        $pageAnchors = [
                                            ['id' => 'promotion', 'label' => 'Promotion', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                                            ['id' => 'updates', 'label' => 'Updates', 'icon' => 'M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z'],
                                            ['id' => 'orders', 'label' => 'Orders', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                                        ];
                                    @endphp
                                @elseif(request('tab') === 'purchases')
                                    @php
                                        $pageAnchors = [
                                            ['id' => '?tab=purchases&status=all', 'label' => 'All Items', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                                            ['id' => '?tab=purchases&status=to-pay', 'label' => 'To Pay', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                                            ['id' => '?tab=purchases&status=to-ship', 'label' => 'To Ship', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                                            ['id' => '?tab=purchases&status=completed', 'label' => 'Completed', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                        ];
                                    @endphp
                                @else
                                    @php
                                        $pageAnchors = [
                                            ['id' => 'account-status', 'label' => 'Account Status', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                                            ['id' => 'general', 'label' => 'General', 'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
                                            ['id' => 'security', 'label' => 'Security', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                                            ['id' => 'account-overview', 'label' => 'Account Overview', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                                        ];
                                    @endphp
                                @endif
                                @foreach($pageAnchors as $anchor)
                                    <a href="{{ str_starts_with($anchor['id'], '?') ? $anchor['id'] : '#' . $anchor['id'] }}" @if(str_starts_with($anchor['id'], '?')) @click.prevent="window.dispatchEvent(new CustomEvent('set-purchase-status', { detail: '{{ str_replace('?tab=purchases&status=', '', $anchor['id']) }}' }))" @endif class="flex items-center gap-2 px-3 py-1.5 text-sm text-gray-500 hover:text-brand transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 rounded">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $anchor['icon'] }}"></path></svg>
                                        {{ $anchor['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        </div>
                    </div>
                </aside>

                {{-- Main Content Area --}}
                <main class="lg:col-span-9">

                    {{-- TAB: SETTINGS (Default) --}}
                    @if(request('tab') == 'settings' || !request('tab'))
                        <div x-data="{ shown: false }" x-init="$nextTick(() => shown = true)" x-show="shown" x-cloak x-transition.opacity.duration.300ms class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900">My Account</h2>
                                <p class="text-gray-500">Manage how you appear to Sellers and Buyers</p>
                            </div>

                            <div class="space-y-10">
                                {{-- Account Status --}}
                                <section id="account-status" class="scroll-mt-28">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Account Status</h3>
                                    <div class="border border-gray-100 rounded-xl overflow-hidden divide-y divide-gray-100">
                                        @foreach([['Account Contributor', 'Buyer'], ['Affiliation', 'Student'], ['Status', 'Verified']] as [$label, $value])
                                            <div class="flex justify-between items-center px-4 py-3">
                                                <span class="text-gray-600">{{ $label }}</span>
                                                <span class="font-bold text-gray-900">{{ $value }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </section>

                                {{-- General Information --}}
                                <section id="general" class="scroll-mt-28">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">General Information</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                                        <div>
                                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                Username
                                            </label>
                                            <input id="username" type="text" value="Monching Rivera" placeholder="Enter your Name.." class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                        </div>
                                        <div>
                                            <label for="birthday" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                Birthday
                                            </label>
                                            <input id="birthday" type="date" placeholder="DD/MM/YYYY" class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                        </div>
                                        <div>
                                            <label for="year-level" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-8 4h6"></path></svg>
                                                Year Level
                                            </label>
                                            <select id="year-level" class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                                <option>Select Year Level</option>
                                                <option>1st Year</option>
                                                <option>2nd Year</option>
                                                <option>3rd Year</option>
                                                <option>4th Year</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="age" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"></path></svg>
                                                Age
                                            </label>
                                            <input id="age" type="number" value="19" placeholder="Enter your Age..." class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                        </div>
                                        <div>
                                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                Phone Number
                                            </label>
                                            <input id="phone" type="text" placeholder="Phone Number" class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                        </div>
                                        <div>
                                            <label for="program" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                Program
                                            </label>
                                            <input id="program" type="text" placeholder="Enter your Program" class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                        </div>
                                    </div>
                                    <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-brand text-white font-semibold rounded-lg hover:bg-brand/90 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 disabled:opacity-50 disabled:cursor-not-allowed min-h-[44px]">Save Changes</button>
                                        <button type="reset" class="w-full sm:w-auto px-6 py-2.5 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-100 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 disabled:opacity-50 disabled:cursor-not-allowed min-h-[44px]">Discard</button>
                                    </div>
                                </section>

                                {{-- Security --}}
                                <section id="security" class="scroll-mt-28">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Security</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                Email Address
                                            </label>
                                            <input id="email" type="email" value="{{ $user->email }}" readonly class="w-full px-4 py-2.5 text-base rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed outline-none">
                                        </div>
                                        <div x-data="{ show: false }">
                                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                Password
                                            </label>
                                            <div class="relative">
                                                <input id="password" :type="show ? 'text' : 'password'" placeholder="Enter New Password" class="w-full px-4 py-2.5 pr-10 text-base rounded-lg bg-gray-100 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition">
                                                <button type="button" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand transition">
                                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-6">
                                        <button type="button" class="px-6 py-2.5 border border-brand text-brand font-semibold rounded-lg hover:bg-brand hover:text-white transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 disabled:opacity-50 disabled:cursor-not-allowed">Change Password</button>
                                    </div>
                                </section>

                                {{-- Account Overview --}}
                                <section id="account-overview" class="scroll-mt-28">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Account Overview</h3>
                                    <div class="border border-gray-100 rounded-xl overflow-hidden divide-y divide-gray-100">
                                        @foreach([['Member Since', 'August 2025'], ['Total Purchases', '10'], ['Total Product Rated', '10']] as [$label, $value])
                                            <div class="flex justify-between items-center px-4 py-3">
                                                <span class="text-gray-600">{{ $label }}</span>
                                                <span class="font-bold text-gray-900">{{ $value }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            </div>
                        </div>
                    @elseif(request('tab') == 'purchases')
                        @php
                            $orders = [
                                ['id' => 1, 'title' => 'Mechanical Keyboard', 'variation' => 'Matte Black', 'qty' => 3, 'seller' => 'ZeroHours', 'total' => 100000.00, 'status' => 'to-pay', 'image' => 'images/products/placeholder.jpg'],
                                ['id' => 2, 'title' => 'Mechanical Keyboard', 'variation' => 'Matte Black', 'qty' => 3, 'seller' => 'ZeroHours', 'total' => 100000.00, 'status' => 'to-pay', 'image' => null],
                                ['id' => 3, 'title' => 'Mechanical Keyboard', 'variation' => 'Matte Black', 'qty' => 3, 'seller' => 'ZeroHours', 'total' => 100000.00, 'status' => 'completed', 'image' => null],
                                ['id' => 4, 'title' => 'Mechanical Keyboard', 'variation' => 'Matte Black', 'qty' => 3, 'seller' => 'ZeroHours', 'total' => 100000.00, 'status' => 'completed', 'image' => null],
                                ['id' => 5, 'title' => 'Mechanical Keyboard', 'variation' => 'Matte Black', 'qty' => 3, 'seller' => 'ZeroHours', 'total' => 100000.00, 'status' => 'completed', 'image' => null],
                            ]; // TODO(manual): replace with $orders from controller
                            $statusFilter = request('status', 'all');
                            $filteredOrders = collect($orders)->when($statusFilter !== 'all', fn($c) => $c->where('status', $statusFilter));
                        @endphp
                        <div x-data="{ shown: false }" x-init="$nextTick(() => shown = true)" x-show="shown" x-cloak x-transition.opacity.duration.300ms class="space-y-6">
                            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                                <h2 class="text-2xl font-bold text-gray-900">My Purchases</h2>
                                <p class="text-gray-500">Manage your Purchases</p>
                            </div>
                             <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8" x-data="{ status: '{{ request('status', 'all') }}', statuses: {{ Js::from(array_column($orders, 'status')) }}, get hasVisible() { return this.status === 'all' || this.statuses.includes(this.status); } }" @set-purchase-status.window="status = $event.detail; history.replaceState(null, '', '?tab=purchases&status=' + status)">
                                <div class="mb-6 flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto [scrollbar-width:none]">
                                    <span class="text-sm font-medium text-gray-600 mr-2">Sort By:</span>
                                    @php
                                        $pills = [
                                            ['key' => 'all', 'label' => 'All Items', 'count' => count($orders)],
                                            ['key' => 'to-pay', 'label' => 'To Pay', 'count' => collect($orders)->where('status', 'to-pay')->count()],
                                            ['key' => 'completed', 'label' => 'Completed', 'count' => collect($orders)->where('status', 'completed')->count()],
                                        ];
                                    @endphp
                                    @foreach($pills as $pill)
                                        <button type="button" @click="status = '{{ $pill['key'] }}'; history.replaceState(null, '', '?tab=purchases&status=' + status)" :class="status === '{{ $pill['key'] }}' ? 'bg-brand text-white' : 'border border-gray-300 text-gray-700 hover:bg-gray-100'" class="px-4 py-2 rounded-full text-sm font-medium flex-shrink-0 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40">
                                            {{ $pill['label'] }} ({{ $pill['count'] }})
                                        </button>
                                    @endforeach
                                </div>
                                <div class="space-y-4">
                                    @foreach($orders as $order)
                                        <div x-show="status === 'all' || status === '{{ $order['status'] }}'" x-transition.opacity.duration.200ms>
                                            <x-profile.order-card :order="$order" />
                                        </div>
                                    @endforeach
                                    <p x-show="!hasVisible" class="text-gray-500 text-center py-8">No orders yet.</p>
                                </div>
                            </div>
                        </div>
                    @elseif(request('tab') == 'notifications')
                        <div x-data="{ shown: false, read: false, type: '{{ request('type', 'all') }}' }" x-init="$nextTick(() => shown = true)" x-show="shown" x-cloak x-transition.opacity.duration.300ms class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">Notification</h2>
                                    <p class="text-gray-500">Manage your notification</p>
                                </div>
                                <button type="button" @click="read = true" :class="read ? 'text-gray-400' : 'text-brand'" class="text-sm font-semibold hover:underline self-start sm:self-auto">Mark all as read</button>
                            </div>

                            @php
                                $notifType = request('type', 'all');
                                $notifPills = [
                                    ['key' => 'all', 'label' => 'All', 'count' => 3],
                                    ['key' => 'promotion', 'label' => 'Promotion', 'count' => 1],
                                    ['key' => 'updates', 'label' => 'Updates', 'count' => 1],
                                    ['key' => 'orders', 'label' => 'Orders', 'count' => 1],
                                ];
                            @endphp
                            <div class="flex flex-nowrap sm:flex-wrap gap-2 mb-8 overflow-x-auto [scrollbar-width:none]">
                                @foreach($notifPills as $pill)
                                    <button type="button" @click="type = '{{ $pill['key'] }}'; history.replaceState(null, '', '?tab=notifications&type=' + type)" :class="type === '{{ $pill['key'] }}' ? 'bg-brand text-white' : 'border border-gray-300 text-gray-700 hover:bg-gray-100'" class="px-4 py-2 rounded-full text-sm font-medium flex-shrink-0 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40">
                                        {{ $pill['label'] }} ({{ $pill['count'] }})
                                    </button>
                                @endforeach
                            </div>

                            <div class="space-y-6">
                                {{-- Promotion --}}
                                <div id="promotion" x-show="type === 'all' || type === 'promotion'" x-transition.opacity.duration.200ms class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 scroll-mt-28">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="font-bold text-gray-900">Promotion</h3>
                                        <span class="text-xs text-gray-400">View from GCfy and stores you follow</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm transition duration-200 hover:shadow-md hover:-translate-y-0.5 motion-reduce:transform-none">
                                        <div class="flex items-center gap-4">
                                            <div class="p-3 bg-brand/10 text-brand rounded-lg">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-900">ZeroHours Store's</p>
                                                <p class="text-sm text-gray-500">ZeroHours is having a sales for 10.10</p>
                                            </div>
                                        </div>
                                        <button class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 min-h-[44px] sm:min-h-0">Details</button>
                                    </div>
                                </div>

                                {{-- Updates --}}
                                <div id="updates" x-show="type === 'all' || type === 'updates'" x-transition.opacity.duration.200ms class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 scroll-mt-28">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="font-bold text-gray-900">Updates</h3>
                                        <span class="text-xs text-gray-400">View updates and other announcement</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm transition duration-200 hover:shadow-md hover:-translate-y-0.5 motion-reduce:transform-none">
                                        <div class="flex items-center gap-4">
                                            <div class="p-3 bg-brand/10 text-brand rounded-lg">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-900">ZeroHours Store's</p>
                                                <p class="text-sm text-gray-500">ZeroHours is having a sales for 10.10</p>
                                            </div>
                                        </div>
                                        <button class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 min-h-[44px] sm:min-h-0">Details</button>
                                    </div>
                                </div>

                                {{-- Orders --}}
                                <div id="orders" x-show="type === 'all' || type === 'orders'" x-transition.opacity.duration.200ms class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 scroll-mt-28">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="font-bold text-gray-900">Orders</h3>
                                        <span class="text-xs text-gray-400">View your order status updates</span>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm transition duration-200 hover:shadow-md hover:-translate-y-0.5 motion-reduce:transform-none">
                                        <div class="flex items-center gap-4">
                                            <div class="p-3 bg-brand/10 text-brand rounded-lg">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-900">ZeroHours Store's</p>
                                                <p class="text-sm text-gray-500">ZeroHours is having a sales for 10.10</p>
                                            </div>
                                        </div>
                                        <button class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 min-h-[44px] sm:min-h-0">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(request('tab') == 'messages')
                        @php
                            $conversations = [
                                [
                                    'id' => 1,
                                    'name' => 'ZeroHours',
                                    'avatar' => null,
                                    'unread' => false,
                                    'last_at' => '11:00 PM',
                                    'expires_in_days' => 30,
                                    'messages' => [
                                        ['id' => 1, 'from' => 'them', 'body' => 'Where na po kayo? Nakapagtime na po kayo?', 'at' => '10:55 PM'],
                                        ['id' => 2, 'from' => 'me', 'body' => 'Nasa canteen pa po, 5 mins.', 'at' => '10:56 PM'],
                                        ['id' => 3, 'from' => 'them', 'body' => 'Sige po, hintay lang.', 'at' => '10:57 PM'],
                                        ['id' => 4, 'from' => 'me', 'body' => 'On my way na po.', 'at' => '11:00 PM'],
                                    ],
                                ],
                                [
                                    'id' => 2,
                                    'name' => 'KuyaStore',
                                    'avatar' => null,
                                    'unread' => true,
                                    'last_at' => '10:45 PM',
                                    'expires_in_days' => 12,
                                    'messages' => [
                                        ['id' => 1, 'from' => 'them', 'body' => 'Where na po kayo? Nakapagtime na po kayo?', 'at' => '10:30 PM'],
                                        ['id' => 2, 'from' => 'me', 'body' => 'Oo, nakapagtime na po.', 'at' => '10:35 PM'],
                                        ['id' => 3, 'from' => 'them', 'body' => 'Saan tayo magme-meet?', 'at' => '10:40 PM'],
                                        ['id' => 4, 'from' => 'me', 'body' => 'Sa GC lobby po.', 'at' => '10:42 PM'],
                                        ['id' => 5, 'from' => 'them', 'body' => 'Sige, 10 mins.', 'at' => '10:45 PM'],
                                    ],
                                ],
                                [
                                    'id' => 3,
                                    'name' => 'Bookish Corner',
                                    'avatar' => null,
                                    'unread' => false,
                                    'last_at' => '9:30 PM',
                                    'expires_in_days' => 3,
                                    'messages' => [
                                        ['id' => 1, 'from' => 'them', 'body' => 'Where na po kayo? Nakapagtime na po kayo?', 'at' => '9:10 PM'],
                                        ['id' => 2, 'from' => 'me', 'body' => 'Nasa library po.', 'at' => '9:12 PM'],
                                        ['id' => 3, 'from' => 'them', 'body' => 'Pwede po ba bukas na lang?', 'at' => '9:15 PM'],
                                        ['id' => 4, 'from' => 'me', 'body' => 'Sige po.', 'at' => '9:18 PM'],
                                        ['id' => 5, 'from' => 'them', 'body' => 'Thank you po!', 'at' => '9:25 PM'],
                                        ['id' => 6, 'from' => 'me', 'body' => 'Walang anuman.', 'at' => '9:30 PM'],
                                    ],
                                ],
                            ];
                        @endphp
                        {{-- TODO(manual): replace with $conversations from the controller --}}
                        {{-- TODO(manual): backend scheduled job deletes messages older than 30 days (and their attached images). Frontend only displays this rule. --}}
                        <div x-data="{ shown: false, chats: @js($conversations), activeId: null, minimized: false, draft: '', opener: null, get active() { return this.chats.find(c => c.id === this.activeId) ?? null; }, open(c, el = null) { this.activeId = c.id; this.minimized = false; c.unread = false; this.opener = el; this.$nextTick(() => { this.scrollDown(); if (window.matchMedia('(min-width: 640px)').matches && this.$refs.draftInput) this.$refs.draftInput.focus(); }); }, close() { const opener = this.opener; this.activeId = null; this.draft = ''; this.minimized = false; this.opener = null; this.$nextTick(() => { if (opener) opener.focus(); }); }, scrollDown() { const el = this.$refs.thread; if (el) el.scrollTop = el.scrollHeight; }, send() { const t = this.draft.trim(); if (!t || !this.active) return; this.active.messages.push({ id: Date.now(), from: 'me', body: t, at: 'Just now' }); this.draft = ''; this.$nextTick(() => this.scrollDown()); } }" x-init="$nextTick(() => shown = true)" x-show="shown" x-cloak x-transition.opacity.duration.300ms class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900">Messages</h2>
                                <p class="text-gray-500">Compilation of Messages</p>
                                <div class="mt-3 flex items-center gap-2 rounded-xl bg-gray-50 px-3 py-2 text-sm text-gray-500">
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Messages are automatically deleted after 30 days to save storage.</span>
                                </div>
                            </div>

                            <div class="space-y-4">
                                @forelse ($conversations as $c)
                                @empty
                                    <p class="text-sm text-gray-500">No messages yet.</p>
                                @endforelse

                                <template x-for="c in chats" :key="c.id">
                                    <button type="button" @click="open(c, $event.currentTarget)" :class="activeId === c.id ? 'bg-gray-50 ring-1 ring-brand/30' : ''" class="flex w-full items-center gap-4 rounded-2xl border border-gray-100 p-4 text-left transition duration-200 hover:bg-gray-50 hover:shadow-md hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 min-h-[44px] sm:min-h-0 motion-reduce:transform-none" :aria-label="'Open conversation with ' + c.name">
                                        <div class="h-12 w-12 shrink-0 rounded-full bg-gray-200"></div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <h4 class="truncate text-gray-900" :class="c.unread ? 'font-semibold' : 'font-bold'" x-text="c.name"></h4>
                                                <div class="flex shrink-0 flex-col items-end gap-1">
                                                    <span class="text-xs text-gray-400" x-text="c.last_at + ' • ' + (c.unread ? 'Unread' : 'Seen')"></span>
                                                    <span class="text-xs text-gray-400" :class="c.expires_in_days <= 7 ? 'text-brand font-medium' : ''" x-text="'Deletes in ' + c.expires_in_days + ' days'"></span>
                                                </div>
                                            </div>
                                            <p class="truncate text-sm text-gray-600" x-text="(c.messages.length ? c.messages[c.messages.length - 1].body : '')"></p>
                                        </div>
                                        <span x-show="c.unread" class="h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span>
                                    </button>
                                </template>
                            </div>

                            <x-profile.chat-window />
                        </div>
                    @endif

                </main>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var key = 'profileScroll';
            var saved = sessionStorage.getItem(key);
            if (saved !== null) {
                var y = parseInt(saved, 10) || 0;
                setTimeout(function () { window.scrollTo(0, y); }, 150);
                sessionStorage.removeItem(key);
            }
            document.addEventListener('click', function (e) {
                var a = e.target && e.target.closest ? e.target.closest('a') : null;
                if (a) {
                    var href = a.getAttribute('href') || '';
                    if (href.indexOf('?') !== -1 || href.indexOf('profile') !== -1) {
                        try { sessionStorage.setItem(key, String(window.scrollY)); } catch (err) {}
                    }
                }
            }, true);
        })();
    </script>
</x-main-layout>
