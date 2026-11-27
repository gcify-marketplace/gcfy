@php
    // TODO(security): seller mode and listing ownership must be enforced server-side.
    $canUseDevOverride = \App\Models\User::devOverrideAllowed(auth()->user());
    $isSellerMode = auth()->check() && (session('mode') === 'seller' || ($canUseDevOverride && request()->query('as') === 'seller'));
@endphp

<x-main-layout>
    <div class="py-12 min-h-screen relative"
         x-data="{ bannerPickerOpen: false }"
         @keydown.escape.window="bannerPickerOpen = false"
         @click.outside="bannerPickerOpen = false"
         @navbar-dropdown-opened.window="bannerPickerOpen = false"
         @open-modal.window="bannerPickerOpen = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Profile Header --}}
            <div class="relative mb-6">
                <div id="profile-banner"
                     class="relative h-40 w-full rounded-t-3xl transition-colors duration-300 shadow-inner"
                     style="background-color: {{ $user->banner_color ?? '#E5E7EB' }};">

                    <button type="button"
                            @click="bannerPickerOpen = !bannerPickerOpen"
                            :aria-expanded="bannerPickerOpen"
                            aria-label="Change banner color"
                            class="absolute right-3 top-3 z-30 inline-flex items-center gap-2 rounded-full bg-black/45 px-3 py-2 text-xs font-bold text-white backdrop-blur-sm transition hover:bg-black/65 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        <span class="hidden sm:inline">Change banner color</span>
                    </button>

                    <div x-show="bannerPickerOpen" x-cloak @click.stop
                         class="absolute right-3 top-14 z-30 rounded-xl bg-white p-3 shadow-xl ring-1 ring-black/5">
                        <p class="text-[10px] font-bold text-gray-500 uppercase text-center px-2 mb-2">Change Banner Color</p>
                        <div class="flex gap-2 flex-wrap justify-center">
                            @php
                                $bannerColors = [
                                    ['name' => 'Red', 'color' => '#ef4444'],
                                    ['name' => 'Blue', 'color' => '#3b82f6'],
                                    ['name' => 'Green', 'color' => '#22c55e'],
                                    ['name' => 'Yellow', 'color' => '#eab308'],
                                    ['name' => 'Purple', 'color' => '#a855f7'],
                                    ['name' => 'Gray', 'color' => '#6b7280'],
                                ];
                            @endphp
                            @foreach($bannerColors as $c)
                                <button type="button"
                                        onclick="updateBannerColor('{{ $c['color'] }}'); Alpine.$data(this.closest('[x-data]')).bannerPickerOpen = false"
                                        class="w-7 h-7 rounded-full border border-white shadow-sm hover:scale-125 transition-transform"
                                        style="background-color: {{ $c['color'] }}"
                                        title="{{ $c['name'] }}">
                                </button>
                            @endforeach
                            <label class="w-7 h-7 rounded-full border border-white shadow-sm overflow-hidden relative flex items-center justify-center cursor-pointer bg-brand text-[8px] font-bold text-white" title="Custom color">
                                <input type="color" onchange="updateBannerColor(this.value)"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                Custom
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Integrated Info Area --}}
                <div class="bg-white rounded-b-3xl shadow-sm border border-gray-200 border-t-0 p-6 flex flex-col md:flex-row gap-6 items-center">
                    <div class="shrink-0 group/avatar relative">
                        <div class="h-28 w-28 md:h-32 md:w-32 rounded-2xl overflow-hidden bg-gray-200 relative border border-gray-100">
                            {{-- Discord-style Hover Overlay for Avatar --}}
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/avatar:opacity-100 transition-opacity duration-200 rounded-2xl z-20 flex flex-col items-center justify-center cursor-pointer"
                                 onclick="document.getElementById('avatar-upload').click()">
                                <div class="bg-white rounded-lg px-3 py-1 shadow-lg flex items-center gap-2 transition duration-200">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="text-xs font-bold text-gray-700">Change Avatar</span>
                                </div>
                                <input type="file" id="avatar-upload" class="hidden" accept="image/*" onchange="uploadAvatar(this)">
                            </div>

                            <div class="h-full w-full rounded-xl overflow-hidden bg-gray-200">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" decoding="async" class="w-full h-full object-cover" id="profile-avatar-preview">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400" id="avatar-placeholder">
                                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 pt-4">
                        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $user->name ?? '' }}</h1>
                        <div class="flex flex-wrap items-center gap-3 mt-1">
                            @if ($user->username)<p class="text-gray-600 font-medium">&#64;{{ $user->username }}</p><span class="w-1 h-1 bg-gray-300 rounded-full"></span>@endif
                            <p class="text-gray-600 font-medium">{{ $user->department?->name ?? ucfirst($user->user_type) }}{{ $user->year_level ? ' · Year '.$user->year_level : '' }}</p>
                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            <p class="text-brand font-bold text-lg capitalize">{{ $user->campus ? $user->campus->name.' Campus' : $user->status }}</p>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Biography</p>
                            <p class="text-gray-600 leading-relaxed max-w-2xl">{{ $user->bio ?? 'No biography provided.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($isSellerMode)
                <div x-data class="mb-6">
                    <x-ui.card class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Sell something</h2>
                            <p class="text-sm text-gray-500">Create a listing and reach buyers on campus.</p>
                        </div>
                        <x-ui.button class="shrink-0" @click="$dispatch('open-listing-modal', { mode: 'create' })">
                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create Listing
                        </x-ui.button>
                    </x-ui.card>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6"
                 x-data="{
                     tab: @js(request('tab', 'settings')),
                     setTab(next) {
                         this.tab = next;
                         const url = new URL(window.location.href);
                         url.searchParams.set('tab', next);
                         window.history.replaceState(null, '', url);
                     }
                 }">
                {{-- Left Sidebar Navigation --}}
                <aside class="lg:col-span-3">
                    <x-ui.card class="p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Profile</h2>
                        <nav class="flex flex-col gap-2 mb-8">
                            @php
                                $tabs = [
                                    ['key' => 'settings', 'label' => 'Settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.072 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                                    ['key' => 'purchases', 'label' => 'Purchases', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                                    ['key' => 'wishlist', 'label' => 'Wishlist', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                                    ['key' => 'notifications', 'label' => 'Notification', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                                    ['key' => 'messages', 'label' => 'Messages', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                                ];
                            @endphp
                            @foreach($tabs as $tab)
                                <button type="button" @click="setTab('{{ $tab['key'] }}')"
                                   class="w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium text-sm transition-colors"
                                   :class="tab === '{{ $tab['key'] }}' ? 'bg-gray-100 text-gray-900 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"></path></svg>
                                    {{ $tab['label'] }}
                                </button>
                            @endforeach
                        </nav>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">On this Page</p>

                            {{-- Notifications anchors --}}
                            <div x-show="tab === 'notifications'" x-cloak class="flex flex-col gap-2">
                                <a href="#promotion" @click="$dispatch('select-notification-filter', 1)" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg> Promotion
                                </a>
                                <a href="#updates" @click="$dispatch('select-notification-filter', 2)" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg> Updates
                                </a>
                                <a href="#orders" @click="$dispatch('select-notification-filter', 3)" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg> Orders
                                </a>
                                <a href="#archived" @click="$dispatch('select-notification-filter', 4)" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg> Archived
                                </a>
                            </div>

                            {{-- Purchases anchors --}}
                            <div x-show="tab === 'purchases'" x-cloak class="flex flex-col gap-2">
                                <a href="?tab=purchases&status=all" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">All Items</a>
                                <a href="?tab=purchases&status=to-pay" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">To Pay</a>
                                <a href="?tab=purchases&status=to-ship" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">To Ship</a>
                                <a href="?tab=purchases&status=completed" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">Completed</a>
                            </div>

                            {{-- Wishlist anchor --}}
                            <div x-show="tab === 'wishlist'" x-cloak class="flex flex-col gap-2">
                                <span class="text-sm text-gray-500">Saved Items</span>
                            </div>

                            {{-- Messages anchor --}}
                            <div x-show="tab === 'messages'" x-cloak class="flex flex-col gap-2">
                                <span class="text-sm text-gray-500">Store Conversations</span>
                            </div>

                            {{-- Settings anchors --}}
                            <div x-show="tab === 'settings'" class="flex flex-col gap-2">
                                <a href="#account-status" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Account Status
                                </a>
                                <a href="#general" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg> General
                                </a>
                                <a href="#security" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg> Security
                                </a>
                                <a href="#account-overview" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Account Overview
                                </a>
                            </div>
                        </div>
                    </x-ui.card>
                </aside>

                {{-- Main Content Area --}}
                <main class="lg:col-span-9">
                    <div x-show="tab === 'settings'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4">
                        <x-ui.card class="p-8">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900">My Account</h2>
                                <p class="text-gray-500">Manage how you appear to Sellers and Buyers</p>
                            </div>

                            <div class="space-y-12">
                                {{-- Account Status (users.user_type / users.status / email_verified_at) --}}
                                <section id="account-status" class="scroll-mt-24">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Account Status</h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between py-2 border-b border-gray-50">
                                            <span class="text-gray-600">Account Type</span>
                                            <span class="font-bold text-gray-900 capitalize">{{ $user->user_type }}{{ $user->store ? ' · seller' : '' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-50">
                                            <span class="text-gray-600">Affiliation</span>
                                            <span class="font-bold text-gray-900 text-right">{{ $user->department?->college?->code ?? 'Gordon College' }}{{ $user->department ? ' · '.$user->department->name : '' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2">
                                            <span class="text-gray-600">Status</span>
                                            <span class="font-bold {{ $user->status === 'active' ? 'text-green-700' : 'text-amber-700' }} capitalize">{{ $user->status }}{{ $user->email_verified_at ? ' · email verified' : ' · email not verified' }}</span>
                                        </div>
                                    </div>
                                </section>

                                {{-- General Information: PATCH /profile (ProfileUpdateRequest, real users columns) --}}
                                <section id="general" class="scroll-mt-24">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">General Information</h3>
                                    @if (session('status') === 'profile-updated')
                                        <div role="status" class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">Profile saved. Your public seller profile shows the new details too.</div>
                                    @endif
                                    @if ($errors->any() && ! $errors->updatePassword->any() && ! $errors->userDeletion->any())
                                        <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">Please fix the highlighted fields.</div>
                                    @endif
                                    <form method="POST" action="{{ route('profile.update') }}" id="profile-general-form">
                                        @csrf
                                        @method('PATCH')
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <x-input-label for="first_name" value="First Name" />
                                                <x-text-input id="first_name" class="mt-1 w-full bg-gray-100 text-gray-500 cursor-not-allowed" :value="$user->first_name" disabled />
                                            </div>
                                            <div>
                                                <x-input-label for="last_name" value="Last Name" />
                                                <x-text-input id="last_name" class="mt-1 w-full bg-gray-100 text-gray-500 cursor-not-allowed" :value="$user->last_name" disabled />
                                            </div>
                                            <p class="md:col-span-2 -mt-4 text-xs text-gray-400">Set at registration and cannot be changed. Contact support if your name needs correction.</p>
                                            <div>
                                                <x-input-label for="username" value="Username" />
                                                <x-text-input id="username" name="username" class="mt-1 w-full" :value="old('username', $user->username)" maxlength="20" placeholder="e.g. ana_reyes" />
                                                <p class="mt-1 text-xs text-gray-400">3–20 characters (letters, numbers, dashes, underscores).</p>
                                                <x-input-error :messages="$errors->get('username')" class="mt-1" />
                                            </div>
                                            <div>
                                                <x-input-label for="phone" value="Phone Number" />
                                                <x-text-input id="phone" name="phone" type="tel" class="mt-1 w-full" :value="old('phone', $user->phone)" maxlength="30" placeholder="0917 123 4567" />
                                                <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                                            </div>
                                            <div>
                                                <x-input-label for="department_id" value="Program" />
                                                <select id="department_id" name="department_id" class="mt-1 w-full min-h-[42px] rounded-md border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                                                    <option value="">Not set</option>
                                                    @foreach ($departments->groupBy(fn ($d) => $d->college?->code ?? 'Other') as $college => $list)
                                                        <optgroup label="{{ $college }}">
                                                            @foreach ($list as $dept)
                                                                <option value="{{ $dept->department_id }}" @selected((string) old('department_id', $user->department_id) === (string) $dept->department_id)>{{ $dept->name }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>
                                                <x-input-error :messages="$errors->get('department_id')" class="mt-1" />
                                            </div>
                                            <div>
                                                <x-input-label for="year_level" value="Year Level" />
                                                <select id="year_level" name="year_level" class="mt-1 w-full min-h-[42px] rounded-md border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                                                    <option value="">Not set</option>
                                                    @foreach ([1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year', 5 => '5th Year'] as $value => $label)
                                                        <option value="{{ $value }}" @selected((string) old('year_level', $user->year_level) === (string) $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <x-input-error :messages="$errors->get('year_level')" class="mt-1" />
                                            </div>
                                            <div>
                                                <x-input-label for="campus_id" value="Campus" />
                                                <select id="campus_id" name="campus_id" class="mt-1 w-full min-h-[42px] rounded-md border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                                                    <option value="">Not set</option>
                                                    @foreach ($campuses as $campus)
                                                        <option value="{{ $campus->campus_id }}" @selected((string) old('campus_id', $user->campus_id) === (string) $campus->campus_id)>{{ $campus->name }}</option>
                                                    @endforeach
                                                </select>
                                                <x-input-error :messages="$errors->get('campus_id')" class="mt-1" />
                                            </div>
                                            <div>
                                                <x-input-label for="student_id_number" value="Student / Employee ID" />
                                                <x-text-input id="student_id_number" class="mt-1 w-full bg-gray-100 text-gray-500 cursor-not-allowed" :value="$user->student_id_number ?? \App\Models\User::extractStudentIdFromEmail((string) $user->email) ?? ''" placeholder="Not applicable" disabled />
                                                <p class="mt-1 text-xs text-gray-400">Automatically fetched from your Gordon College email and cannot be changed.</p>
                                            </div>
                                            <div class="md:col-span-2" x-data="{ bioText: @js((string) old('bio', $user->bio ?? '')) }">
                                                <div class="flex items-center justify-between gap-2">
                                                    <x-input-label for="bio" value="Biography" />
                                                    <span class="text-xs text-gray-400" x-text="bioText.length + '/50'"></span>
                                                </div>
                                                <textarea id="bio" name="bio" rows="2" maxlength="50" x-model="bioText" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand" placeholder="Max 50 characters">{{ old('bio', $user->bio) }}</textarea>
                                                <p class="mt-1 text-xs text-gray-400">Max 50 characters.</p>
                                                <x-input-error :messages="$errors->get('bio')" class="mt-1" />
                                            </div>
                                        </div>
                                        <div class="mt-8 flex gap-3">
                                            <button type="submit" class="px-6 py-2 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition active:scale-95">Save Changes</button>
                                            <a href="{{ route('profile.edit', ['tab' => 'settings']) }}" class="px-6 py-2 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600 transition active:scale-95">Discard</a>
                                        </div>
                                    </form>
                                </section>

                                {{-- Security: email is read-only; password resets are handled by Gordon College MIS --}}
                                <section id="security" class="scroll-mt-24">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Security</h3>
                                    <div class="mb-4">
                                        <x-input-label for="account_email" value="Email Address" />
                                        <x-text-input id="account_email" type="email" class="mt-1 w-full bg-gray-100 text-gray-500 cursor-not-allowed" :value="$user->email" disabled />
                                        <p class="mt-1 text-xs text-gray-400">Your verified email is your login and cannot be changed here.</p>
                                    </div>
                                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
                                        <p class="font-semibold text-gray-900">Need a password reset?</p>
                                        <p class="mt-1 leading-relaxed text-gray-600">
                                            Passwords cannot be changed here. To request a password reset, email
                                            <a href="mailto:webadmin@gordoncollege.edu.ph" class="font-semibold text-brand hover:underline">webadmin@gordoncollege.edu.ph</a>
                                            using your Gordon College domain email or registered alternate email, or visit the
                                            <span class="font-semibold text-gray-800">Gordon College MIS office (3rd floor, Rm. 302)</span>.
                                        </p>
                                    </div>
                                </section>

                                {{-- Account Overview (derived counts) --}}
                                <section id="account-overview" class="scroll-mt-24">
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Account Overview</h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between py-2 border-b border-gray-50">
                                            <span class="text-gray-600">Member Since</span>
                                            <span class="font-bold text-gray-900">{{ $user->created_at?->format('F Y') ?? '' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-50">
                                            <span class="text-gray-600">Total Purchases</span>
                                            <span class="font-bold text-gray-900">{{ $totalPurchases ?? 0 }}</span>
                                        </div>
                                        <div class="flex justify-between py-2">
                                            <span class="text-gray-600">Total Products Rated</span>
                                            <span class="font-bold text-gray-900">{{ $totalRated ?? 0 }}</span>
                                        </div>
                                    </div>
                                </section>

                                {{-- Delete / close account (AccountService: deleted without history, otherwise closed) --}}
                                <section id="delete-account" class="scroll-mt-24" x-data="{ confirming: {{ $errors->userDeletion->any() ? 'true' : 'false' }} }">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Account</h3>
                                    <p class="text-sm text-gray-500">Finish or cancel your open orders first. If you have past orders, reviews or chats, your account is closed instead (the records stay for the sellers and buyers you traded with).</p>
                                    <button type="button" x-show="!confirming" @click="confirming = true" class="mt-4 px-6 py-2 border border-red-300 text-red-700 font-bold rounded-lg hover:bg-red-50 transition">Delete my account</button>
                                    <form x-show="confirming" x-cloak method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-start">
                                        @csrf
                                        @method('DELETE')
                                        <div class="flex-1">
                                            <x-text-input name="password" type="password" class="w-full" placeholder="Enter your password to confirm" aria-label="Password" required />
                                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
                                        </div>
                                        <button type="submit" class="px-6 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">Confirm delete</button>
                                        <button type="button" @click="confirming = false" class="px-6 py-2 border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition">Cancel</button>
                                    </form>
                                </section>
                            </div>
                        </x-ui.card>
                    </div>
                    <div x-show="tab === 'purchases'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4">
                        @php
                            // From ProfileController@edit (OrderPresenter::buyerCard): one card per order.
                            $orders = $purchaseOrders ?? [];
                            $badge = [
                                'to-pay' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                'to-ship' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'completed' => 'bg-green-50 text-green-700 border-green-200',
                                'cancelled' => 'bg-gray-100 text-gray-600 border-gray-200',
                                'returns' => 'bg-orange-50 text-orange-700 border-orange-200',
                            ];
                        @endphp
                        <div class="space-y-6" x-data="{ filter: @js(in_array(request('status'), ['to-pay', 'to-ship', 'completed', 'cancelled', 'returns'], true) ? request('status') : 'all') }">
                            @if (session('status') && request('tab') === 'purchases')
                                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">{{ session('status') }}</div>
                            @endif
                            @if (session('error') && request('tab') === 'purchases')
                                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ session('error') }}</div>
                            @endif
                            <x-ui.card class="p-4 sm:p-8">
                                <div class="mb-6 sm:mb-8">
                                    <h2 class="text-2xl font-bold text-gray-900">My Purchases</h2>
                                    <p class="text-gray-500">Manage your purchases and track your orders</p>
                                </div>
                                <div class="mb-6 sm:mb-8">
                                    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <span class="shrink-0 text-sm font-bold text-gray-400 uppercase tracking-wider">Sort By:</span>
                                        <div class="scrollbar-hide flex w-full gap-2 overflow-x-auto rounded-xl bg-gray-100 p-1 sm:inline-flex sm:w-auto sm:overflow-visible">
                                            <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="min-h-[44px] shrink-0 rounded-lg px-3 py-2 text-xs font-bold transition-all sm:min-h-0 sm:px-4 sm:py-1.5">
                                                All Items ({{ count($orders) }})
                                            </button>
                                            <button type="button" @click="filter = 'to-pay'" :class="filter === 'to-pay' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="min-h-[44px] shrink-0 rounded-lg px-3 py-2 text-xs font-bold transition-all sm:min-h-0 sm:px-4 sm:py-1.5">
                                                To Pay ({{ collect($orders)->where('status','to-pay')->count() }})
                                            </button>
                                            <button type="button" @click="filter = 'to-ship'" :class="filter === 'to-ship' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="min-h-[44px] shrink-0 rounded-lg px-3 py-2 text-xs font-bold transition-all sm:min-h-0 sm:px-4 sm:py-1.5">
                                                To Meet Up ({{ collect($orders)->where('status','to-ship')->count() }})
                                            </button>
                                            <button type="button" @click="filter = 'completed'" :class="filter === 'completed' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="min-h-[44px] shrink-0 rounded-lg px-3 py-2 text-xs font-bold transition-all sm:min-h-0 sm:px-4 sm:py-1.5">
                                                Completed ({{ collect($orders)->where('status','completed')->count() }})
                                            </button>
                                            <button type="button" @click="filter = 'returns'" :class="filter === 'returns' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="min-h-[44px] shrink-0 rounded-lg px-3 py-2 text-xs font-bold transition-all sm:min-h-0 sm:px-4 sm:py-1.5">
                                                Returns ({{ collect($orders)->where('has_return', true)->count() }})
                                            </button>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4">
                                        @forelse($orders as $order)
                                            <div class="p-4 border border-gray-100 rounded-2xl hover:bg-gray-50/50 transition" x-show="filter === 'all' || filter === '{{ $order['status'] }}'{{ $order['has_return'] ? " || filter === 'returns'" : '' }}" x-transition>
                                            <div class="flex flex-wrap items-start gap-3 group sm:flex-nowrap sm:items-center sm:gap-4">
                                                @if (! empty($order['product_id']))
                                                    <a href="{{ route('products.show', $order['product_id']) }}" class="block h-20 w-20 rounded-xl bg-gray-100 shrink-0 overflow-hidden border border-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                                        <img src="{{ asset($order['image'] ?? 'images/products/placeholder.jpg') }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" alt="{{ $order['title'] ?? 'Product' }}">
                                                    </a>
                                                @else
                                                    <div class="h-20 w-20 rounded-xl bg-gray-100 shrink-0 overflow-hidden border border-gray-100">
                                                        <img src="{{ asset($order['image'] ?? 'images/products/placeholder.jpg') }}" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="{{ $order['title'] ?? 'Product' }}">
                                                    </div>
                                                @endif
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-start justify-between gap-2 sm:flex-nowrap">
                                                        <div class="min-w-0">
                                                            <h4 class="break-words font-bold text-gray-900">
                                                                @if (! empty($order['product_id']))
                                                                    <a href="{{ route('products.show', $order['product_id']) }}" class="transition hover:text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                                                                        {{ $order['title'] ?? 'Unnamed Product' }}
                                                                    </a>
                                                                @else
                                                                    {{ $order['title'] ?? 'Unnamed Product' }}
                                                                @endif
                                                            </h4>
                                                            <p class="mt-1 break-words text-xs text-gray-500">Order <span class="font-mono text-gray-700 font-medium">{{ $order['order_number'] }}</span> · {{ $order['placed'] }}</p>
                                                        </div>
                                                        <span class="px-2 py-1 text-[10px] font-black uppercase tracking-tighter rounded-md border {{ $badge[$order['status']] ?? $badge['cancelled'] }}">
                                                            {{ $order['status_label'] ?? 'Pending' }}
                                                        </span>
                                                    </div>
                                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2">
                                                        <p class="text-xs text-gray-500">Qty: <span class="text-gray-700 font-bold">{{ $order['qty'] ?? 1 }}</span></p>
                                                        <p class="text-xs text-gray-500">Seller: <span class="text-gray-700 font-bold">{{ $order['seller'] ?? 'Unknown' }}</span></p>
                                                        <p class="text-xs text-gray-500">Payment: <span class="text-gray-700 font-bold">{{ $order['payment'] ?? 'Cash' }}</span></p>
                                                        @if (! empty($order['gcash']))
                                                            <p class="text-xs text-gray-500">Send GCash to: <span class="text-gray-700 font-bold">{{ $order['gcash']['name'] }} · {{ $order['gcash']['number'] }}</span></p>
                                                        @endif
                                                        @if ($order['meetup'])
                                                            <p class="text-xs text-gray-500">Meet-up: <span class="text-gray-700 font-bold">{{ $order['meetup'] }}{{ $order['meetup_when'] ? ' · '.$order['meetup_when'] : '' }}</span></p>
                                                        @endif
                                                        @if ($order['meetup_notes'])
                                                            <p class="text-xs text-gray-500">Note: <span class="text-gray-700">{{ $order['meetup_notes'] }}</span></p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between gap-2 sm:w-auto sm:shrink-0 sm:flex-col sm:items-end sm:text-right">
                                                    <div>
                                                        <p class="text-[10px] font-bold text-gray-400 uppercase">Total</p>
                                                        <p class="text-lg font-black text-gray-900">₱{{ number_format($order['total'] ?? 0, 2) }}</p>
                                                        @if (! empty($order['discount']))
                                                            <p class="text-[10px] font-semibold text-green-700">{{ $order['voucher'] }} -₱{{ number_format($order['discount'], 2) }}</p>
                                                        @endif
                                                    </div>
                                                    @if ($order['can_cancel'])
                                                        {{-- Buyers may cancel while the order is still "To Pay" (OrderStatusService). --}}
                                                        <form method="POST" action="{{ route('orders.status', $order['order_id']) }}" onsubmit="return confirm('Cancel order {{ $order['order_number'] }}?')">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="cancelled"><input type="hidden" name="_return" value="/profile?tab=purchases">
                                                            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-50 sm:min-h-0 sm:py-1">Cancel order</button>
                                                        </form>
                                                    @endif
                                                    @if ($order['can_receive'])
                                                        {{-- The buyer confirms the hand-off happened (completes the order). --}}
                                                        <form method="POST" action="{{ route('orders.status', $order['order_id']) }}" onsubmit="return confirm('Confirm you received order {{ $order['order_number'] }}?')">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="completed"><input type="hidden" name="_return" value="/profile?tab=purchases">
                                                            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand px-3 py-2 text-xs font-bold text-white transition hover:bg-brand/90 sm:min-h-0 sm:py-1">Order received</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                            <x-orders.buyer-panel :order="$order" :forms="$orderForms" />
                                            </div>
                                        @empty
                                            <x-ui.empty-state title="No purchases yet" message="Items you buy will appear here." />
                                        @endforelse
                                    </div>
                                </div>
                            </x-ui.card>
                        </div>
                    </div>
                    <div x-show="tab === 'notifications'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4">
                        <div class="space-y-6"
                             x-on:select-notification-filter.window="active = $event.detail"
                             x-data="{
                            active: 0,
                            busyId: null,
                            items: @js($profileNotifications ?? []),
                            csrf: @js(csrf_token()),
                            get activeItems() { return this.items.filter(n => !n.archived); },
                            get archivedItems() { return this.items.filter(n => n.archived); },
                            groupItems(group) { return this.activeItems.filter(n => n.group === group); },
                            async archive(note) {
                                this.busyId = note.id;
                                try {
                                    const res = await fetch(`/notifications/${note.id}/archive`, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
                                    });
                                    if (res.ok) { note.archived = true; note.read = true; }
                                } finally { this.busyId = null; }
                            },
                            async restore(note) {
                                this.busyId = note.id;
                                try {
                                    const res = await fetch(`/notifications/${note.id}/restore`, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
                                    });
                                    if (res.ok) { note.archived = false; }
                                } finally { this.busyId = null; }
                            },
                            async remove(note) {
                                if (!confirm('Permanently delete this notification?')) return;
                                this.busyId = note.id;
                                try {
                                    const res = await fetch(`/notifications/${note.id}`, {
                                        method: 'DELETE',
                                        headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
                                    });
                                    if (res.ok) { this.items = this.items.filter(n => n.id !== note.id); }
                                } finally { this.busyId = null; }
                            },
                            openNotification(note, event) {
                                if (!note.read) {
                                    note.read = true;
                                    fetch(`/notifications/${note.id}/read`, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
                                        keepalive: true,
                                    }).catch(() => {});
                                }
                                if (!note.href || !document.getElementById('messenger-root')) return;
                                try {
                                    const parsed = new URL(note.href, window.location.origin);
                                    const openChatId = parsed.searchParams.get('open_chat');
                                    if (openChatId) {
                                        event.preventDefault();
                                        const storeMatch = parsed.pathname.match(/^\/(?:vendor|u)\/(\d+)$/);
                                        const store = storeMatch ? Number(storeMatch[1]) : null;
                                        window.dispatchEvent(new CustomEvent('open-chat', {
                                            detail: { conversationId: Number(openChatId), store },
                                        }));
                                    }
                                } catch (e) {}
                            }
                        }">
                            <x-ui.card class="p-8">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Notification</h2>
                                        <p class="text-gray-500">Manage your notifications and archived items</p>
                                    </div>
                                    <div class="inline-flex flex-wrap gap-1 p-1 bg-gray-100 rounded-xl">
                                        <button type="button" @click="active = 0" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors" :class="active === 0 ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">All (<span x-text="activeItems.length"></span>)</button>
                                        <button type="button" @click="active = 1" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors" :class="active === 1 ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">Promotion (<span x-text="groupItems('promotion').length"></span>)</button>
                                        <button type="button" @click="active = 2" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors" :class="active === 2 ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">Updates (<span x-text="groupItems('updates').length"></span>)</button>
                                        <button type="button" @click="active = 3" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors" :class="active === 3 ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">Orders (<span x-text="groupItems('orders').length"></span>)</button>
                                        <button type="button" @click="active = 4" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors" :class="active === 4 ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">Archived (<span x-text="archivedItems.length"></span>)</button>
                                    </div>
                                </div>
                            </x-ui.card>

                            {{-- Notification Categories --}}
                            <div class="backdrop-blur-md bg-white/60 border border-white/40 rounded-3xl p-6 shadow-sm">
                                <div class="grid grid-cols-1 gap-3">
                                    @php
                                        $notifCategories = [
                                            ['id' => 'promotion', 'title' => 'Promotion', 'desc' => 'View from GCfy and stores you follow', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                                            ['id' => 'updates', 'title' => 'Updates', 'desc' => 'View updates and other announcement', 'icon' => 'M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z'],
                                            ['id' => 'orders', 'title' => 'Orders', 'desc' => 'View your order status updates', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                                        ];
                                    @endphp

                                    @foreach($notifCategories as $cat)
                                        <x-ui.card :id="$cat['id']" class="p-6 scroll-mt-24" x-show="active === 0 || active === {{ $loop->index + 1 }}" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                            <div class="flex justify-between items-center mb-6">
                                                <h3 class="font-bold text-gray-900 text-lg">{{ $cat['title'] }}</h3>
                                                <span class="text-xs text-gray-400">{{ $cat['desc'] }}</span>
                                            </div>

                                            <div class="space-y-3">
                                                <template x-for="note in groupItems('{{ $cat['id'] }}')" :key="note.id">
                                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 border border-gray-100 rounded-2xl hover:bg-gray-50 transition group" :class="note.read ? '' : 'bg-brand/5'">
                                                        <div class="flex items-center gap-4 min-w-0">
                                                            <div class="p-3 bg-gray-100 rounded-xl group-hover:bg-white transition-colors shrink-0">
                                                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cat['icon'] }}"></path>
                                                                </svg>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-bold text-gray-900 truncate" x-text="note.title"></p>
                                                                <p class="text-sm text-gray-500" x-text="note.message"></p>
                                                                <p class="text-xs text-gray-400" x-text="note.time"></p>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-2 shrink-0">
                                                            <template x-if="note.href">
                                                                <a :href="note.href" @click="openNotification(note, $event)" class="px-3.5 py-2 text-xs font-bold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">Details</a>
                                                            </template>
                                                            <button type="button" @click="archive(note)" :disabled="busyId === note.id" class="px-3.5 py-2 text-xs font-bold text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100 transition disabled:opacity-50">Archive</button>
                                                        </div>
                                                    </div>
                                                </template>
                                                <p x-show="groupItems('{{ $cat['id'] }}').length === 0" class="text-sm text-gray-400">Nothing here yet.</p>
                                            </div>
                                        </x-ui.card>
                                    @endforeach

                                    {{-- Archived Notifications --}}
                                    <x-ui.card id="archived" class="p-6 scroll-mt-24" x-show="active === 4" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                        <div class="flex justify-between items-center mb-6">
                                            <h3 class="font-bold text-gray-900 text-lg">Archived</h3>
                                            <span class="text-xs text-gray-400">Restore notifications or delete them permanently</span>
                                        </div>

                                        <div class="space-y-3">
                                            <template x-for="note in archivedItems" :key="note.id">
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 border border-gray-100 rounded-2xl bg-gray-50/70 transition">
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-gray-700 truncate" x-text="note.title"></p>
                                                        <p class="text-sm text-gray-500" x-text="note.message"></p>
                                                        <p class="text-xs text-gray-400" x-text="note.time"></p>
                                                    </div>
                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <template x-if="note.href">
                                                            <a :href="note.href" @click="openNotification(note, $event)" class="px-3 py-1.5 text-xs font-bold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">Details</a>
                                                        </template>
                                                        <button type="button" @click="restore(note)" :disabled="busyId === note.id" class="px-3 py-1.5 text-xs font-bold text-brand bg-brand-50 border border-brand/20 rounded-lg hover:bg-brand-100 transition disabled:opacity-50">Restore</button>
                                                        <button type="button" @click="remove(note)" :disabled="busyId === note.id" class="px-3 py-1.5 text-xs font-bold text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition disabled:opacity-50">Delete</button>
                                                    </div>
                                                </div>
                                            </template>
                                            <p x-show="archivedItems.length === 0" class="text-sm text-gray-400">No archived notifications.</p>
                                        </div>
                                    </x-ui.card>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div x-show="tab === 'messages'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4">
                        <div class="space-y-6">
                            <x-ui.card class="p-8">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Messages</h2>
                                        <p class="text-gray-500">Your chats with stores. Open the inbox to see buying and selling chats together.</p>
                                    </div>
                                    <a href="{{ route('messages.index') }}" class="shrink-0 rounded-xl bg-brand px-4 py-2 text-center text-sm font-bold text-white hover:opacity-90">Open inbox</a>
                                </div>
                            </x-ui.card>
                            <x-ui.card class="p-6 space-y-4">
                                {{-- Your chats with stores (conversations); a click opens the chat dock (open-chat event). --}}
                                @forelse ($profileChats ?? [] as $chat)
                                <button type="button" @click="window.dispatchEvent(new CustomEvent('open-chat', { detail: { store: {{ (int) $chat['storeId'] }} } }))" class="w-full text-left flex items-center justify-between gap-4 p-4 border border-gray-100 rounded-2xl hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-4 min-w-0">
                                        <div class="h-12 w-12 rounded-full shrink-0 flex items-center justify-center text-sm font-bold {{ $chat['tone'] }}">{{ $chat['initials'] }}</div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-gray-900 truncate">{{ $chat['name'] }}</p>
                                            <p class="text-sm text-gray-500 truncate">{{ $chat['preview'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-xs text-gray-400">{{ $chat['date'] }}</p>
                                        <p class="text-xs font-bold {{ $chat['unread'] ? 'text-brand' : 'text-gray-400' }}">{{ $chat['unread'] ? 'New' : 'Seen' }}</p>
                                    </div>
                                </button>
                                @empty
                                    <x-ui.empty-state title="No messages yet" message="Use Message Seller on a product or store page to start a chat." />
                                @endforelse
                            </x-ui.card>
                        </div>
                    </div>
                    <div x-show="tab === 'wishlist'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="space-y-6">
                            <x-ui.card class="p-8">
                                <h2 class="text-2xl font-bold text-gray-900">Wishlist</h2>
                                <p class="text-gray-500">Items you saved with the heart button</p>
                            </x-ui.card>
                            <x-ui.card class="p-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @forelse ($wishlist ?? [] as $saved)
                                    <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-2xl">
                                        <img src="{{ $saved['image'] ?: asset('images/products/placeholder.jpg') }}" alt="" class="h-16 w-16 rounded-xl object-cover bg-gray-100" loading="lazy">
                                        <div class="min-w-0 flex-1">
                                            <a href="{{ route('products.show', $saved['id']) }}" class="block font-bold text-gray-900 truncate hover:text-brand">{{ $saved['name'] }}</a>
                                            <p class="text-sm font-bold text-brand">₱{{ number_format($saved['price'], 2) }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('wishlist.toggle', $saved['id']) }}">
                                            @csrf
                                            <input type="hidden" name="_return" value="/profile?tab=wishlist">
                                            <button type="submit" class="rounded-lg border border-gray-200 px-3 py-1 text-xs font-bold text-gray-600 hover:bg-gray-50">Remove</button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="sm:col-span-2"><x-ui.empty-state title="Your wishlist is empty" message="Tap the heart on a product to save it here." /></div>
                                @endforelse
                                </div>
                            </x-ui.card>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
    @if ($isSellerMode)
        <x-products.listing-form-modal mode="create" :can-manage-listing="true" />
    @endif
</x-main-layout>

<script>
    async function updateBannerColor(color) {
        try {
            const response = await fetch('/profile/update-banner', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ banner_color: color })
            });
            if (response.ok) {
                const banner = document.getElementById('profile-banner');
                if (banner) {
                    banner.style.backgroundColor = color;
                }
            } else {
                alert('Failed to update banner color');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while updating the banner color');
        }
    }

    async function uploadAvatar(input) {
        if (!input.files || !input.files[0]) return;

        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const previewUrl = e.target.result;
            const placeholder = document.getElementById('avatar-placeholder');
            const img = document.getElementById('profile-avatar-preview');

            if (img) {
                img.src = previewUrl;
            } else if (placeholder) {
                placeholder.outerHTML = `<img src="${previewUrl}" id="profile-avatar-preview" class="w-full h-full object-cover">`;
            }
        };

        reader.readAsDataURL(file);

        try {
            const formData = new FormData();
            formData.append('avatar', file);

            const response = await fetch('/profile/update-avatar', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });
            if (!response.ok) {
                const body = await response.json().catch(() => ({}));
                alert((body.errors && body.errors.avatar && body.errors.avatar[0]) || 'Could not save the photo. Use a JPG, PNG or WebP under 2 MB.');
            }
        } catch (error) {
            console.error('Error uploading avatar:', error);
        }
    }
</script>
