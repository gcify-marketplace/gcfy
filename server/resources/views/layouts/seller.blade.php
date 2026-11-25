{{--
    Seller Hub Layout (seller-only pages).

    Access rule (stub): routes require auth + verified email; this layout also
    requires session('mode') === 'seller' (or the local-only ?as=seller override).
    There is no seller_mode column on users yet.
    TODO(backend): enforce a real seller-mode flag in middleware. Hiding markup
    is not security.
--}}
@php
    $canUseDevOverride = \App\Models\User::devOverrideAllowed(auth()->user());
    $asSeller = $canUseDevOverride && request()->query('as') === 'seller';
    $canAccessSellerHub = auth()->check()
        && auth()->user()->hasVerifiedEmail()
        && ($asSeller || session('mode') === 'seller');
    $user = auth()->user();
    $userInitial = $user && ! empty($user->name) ? mb_strtoupper(mb_substr(trim($user->name), 0, 1)) : 'S';
    $canVerifyEmail = $user && $user->hasVerifiedEmail();
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'seller.dashboard', 'match' => 'seller.dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 0m-2-0v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
        ['label' => 'Products', 'route' => 'seller.products', 'match' => 'seller.products', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
        ['label' => 'Inventory', 'route' => 'seller.inventory', 'match' => 'seller.inventory', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
        ['label' => 'Orders', 'route' => 'seller.orders', 'match' => 'seller.orders', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>'],
        ['label' => 'Promotions', 'route' => 'seller.promotions', 'match' => 'seller.promotions', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-5.172 5.172a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 11V6a3 3 0 013-3z"/>'],
        ['label' => 'Messages', 'route' => 'seller.messages', 'match' => 'seller.messages', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>'],
        ['label' => 'Reviews', 'route' => 'seller.reviews', 'match' => 'seller.reviews', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
        ['label' => 'Payout', 'route' => 'seller.payout', 'match' => 'seller.payout', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>'],
        ['label' => 'Settings', 'route' => 'seller.settings', 'match' => 'seller.settings', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.072 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>'],
    ];
    // TODO(backend): real per-user notification inbox; dot count swaps with the mock layer.
    // Only computed when the Seller Hub shell is authorized; the "Sellers only"
    // interstitial never needs the inbox.
    $unreadCount = $canAccessSellerHub
        ? count(array_filter(\App\Support\Mock\MockNotifications::items(), fn ($n) => ! $n['read']))
        : 0;
@endphp

<x-layouts.base :show-back-to-top="false" :title="(isset($title) && $title ? $title.' · Seller Hub · ' : 'Seller Hub · ').config('app.name', 'GCfy')">
@if (! $canAccessSellerHub)
    {{-- Access denied (stub; routes also require auth + verified email). --}}
    <div class="min-h-screen flex flex-col items-center justify-center px-6 py-20 text-center">
        <div class="w-full max-w-md rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-brand">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
             <h1 class="mt-5 text-2xl font-black tracking-tight text-gray-900">Sellers only</h1>
             @auth
                 @if (! $canVerifyEmail)
                     <p class="mt-2 text-sm leading-relaxed text-gray-500">The Seller Hub is for verified Gordon College students. Verify your school email to continue.</p>
                     <a href="{{ route('verification.notice') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Verify your email</a>
                 @elseif (auth()->user()->role === 'vendor')
                     <p class="mt-2 text-sm leading-relaxed text-gray-500">This area is for the Seller Hub. Your store tools are in the Vendor Hub.</p>
                     <a href="{{ route('vendor.dashboard') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Go to Vendor Hub</a>
                 @else
                     <p class="mt-2 text-sm leading-relaxed text-gray-500">Seller mode is available to your account. Turn it on to open the Seller Hub — it persists for this browser session.</p>
                     <form method="POST" action="{{ route('seller.mode', ['mode' => 'seller']) }}" class="mt-6">
                         @csrf
                         <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                             Turn on seller mode
                         </button>
                     </form>
                 @endif
             @else
                 <p class="mt-2 text-sm leading-relaxed text-gray-500">The Seller Hub is available to verified Gordon College students with seller mode turned on. Sign in with your school account and switch to seller mode to continue.</p>
                 <a href="{{ route('login') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Sign in</a>
             @endauth
            <a href="{{ route('home') }}" class="mt-4 inline-flex text-sm font-semibold text-gray-500 transition hover:text-gray-700">Back to Marketplace &rarr;</a>
        </div>
    </div>
@else
    <div x-data="{ navOpen: false }" class="min-h-screen bg-gray-50">
        {{-- Sidebar (desktop) --}}
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col border-r border-gray-200 bg-white lg:flex xl:w-80">
            <div class="flex flex-col items-center px-6 pb-4 pt-6 text-center">
                <a href="{{ route('home') }}" class="block">
                    <img src="{{ asset('images/auth/gclogoWtagline.png') }}" alt="GC MarketPlace" class="mx-auto block h-auto w-44 xl:w-52">
                </a>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-4" aria-label="Seller navigation">
                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ $active ? 'bg-brand text-white shadow-sm' : 'text-gray-600 hover:bg-brand/5 hover:text-brand' }}"
                    >
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="space-y-2 border-t border-gray-100 p-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-gray-600 transition-colors hover:bg-brand/5 hover:text-brand">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Marketplace
                </a>
            </div>
        </aside>

        {{-- Content column --}}
        <div class="lg:pl-72 xl:pl-80 flex min-h-screen flex-col">
            {{-- Top header --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-2">
                    <button
                        type="button"
                        @click="navOpen = !navOpen"
                        :aria-expanded="navOpen"
                        aria-controls="seller-mobile-nav"
                        aria-label="Toggle seller navigation"
                        class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 lg:hidden"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <p class="truncate text-lg font-bold text-gray-900 sm:text-xl">{{ $title ?? 'Seller Hub' }}</p>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <form method="GET" action="{{ route('products.index') }}" class="relative hidden md:block" role="search">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="search" name="q" placeholder="Search products..." aria-label="Search products" class="h-10 w-56 rounded-full border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none transition focus:border-brand focus:bg-white focus:ring-brand xl:w-64">
                    </form>

                    <a href="{{ route('profile.edit', ['tab' => 'notifications']) }}" aria-label="Notifications{{ $unreadCount > 0 ? ', '.$unreadCount.' unread' : '' }}" class="relative flex h-10 w-10 items-center justify-center rounded-full text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                            <span aria-hidden="true" class="absolute right-1.5 top-1.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white ring-2 ring-white">{{ $unreadCount }}</span>
                        @endif
                    </a>

                    {{-- Account menu: real links (Profile, Switch to Buyer Mode, Log Out) --}}
                    <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                        <button
                            type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="Account menu"
                            class="flex h-9 items-center gap-1.5 rounded-full border border-gray-200 bg-white transition hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                        >
                            <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-brand text-xs font-bold text-white">
                                @if($user && $user->avatar)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($user->avatar, ['http://', 'https://']) ? $user->avatar : asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                @else
                                    <span aria-hidden="true">{{ $userInitial }}</span>
                                @endif
                            </span>
                            <svg class="mr-2 h-4 w-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div
                            x-show="open"
                            x-cloak
                            @click.outside="open = false"
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 z-[150] mt-2 w-72 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-lg max-w-[calc(100vw-1rem)]"
                        >
                            <div class="border-b border-gray-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-gray-900">{{ $user?->name ?? 'Seller' }}</p>
                                <p class="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-brand">Seller Mode</p>
                            </div>
                            <div class="p-1.5">
                                <a href="{{ route('profile.edit') }}" @click="open = false" class="block w-full rounded-lg px-3 py-2 transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                    <span class="flex items-start gap-3">
                                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span class="block text-sm font-semibold text-gray-900">Your Profile</span>
                                    </span>
                                </a>
                                <form method="POST" action="{{ route('seller.mode', ['mode' => 'buyer']) }}">
                                    @csrf
                                    <button type="submit" class="mt-0.5 block w-full rounded-lg px-3 py-2 text-left transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                        <span class="flex items-start gap-3">
                                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                            <span class="block text-sm font-semibold text-gray-900">Switch to Buyer Mode</span>
                                        </span>
                                    </button>
                                </form>
                            </div>
                            <div class="border-t border-gray-100"></div>
                            <div class="p-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                        <span class="flex items-start gap-3">
                                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            <span class="block text-sm font-semibold text-red-600">Log Out</span>
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Mobile navigation --}}
            <div
                id="seller-mobile-nav"
                x-show="navOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="z-20 border-b border-gray-200 bg-white px-4 py-3 lg:hidden"
            >
                <form method="GET" action="{{ route('products.index') }}" role="search" class="relative mb-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="search" name="q" placeholder="Search products..." aria-label="Search products" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none focus:border-brand focus:ring-brand">
                </form>
                <nav class="grid grid-cols-3 gap-2" aria-label="Seller navigation">
                    @foreach($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}" @click="navOpen = false" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-center text-[11px] font-semibold {{ $active ? 'bg-brand text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Main content: recycled bg-pattern.webp sits behind the content area only, under the
                 white overlay, never under the sidebar or top bar. pointer-events-none + lazy <img>
                 so it neither blocks clicks nor janks on scroll. --}}
            <main class="relative flex-1">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
                    <img src="{{ asset('images/auth/bg-pattern.webp') }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover object-center opacity-60">
                    <div class="absolute inset-0 bg-white/80"></div>
                </div>
                <div class="relative mx-auto w-full max-w-[92rem] p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
        <x-seller.toast />
    </div>
@endif
</x-layouts.base>
