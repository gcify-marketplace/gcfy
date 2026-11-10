@props([
    'nav' => [],
    'brandLabel' => 'Dashboard',
    'title' => null,
    'user' => null,
    'userInitial' => 'U',
    'unreadCount' => 0,
])

@php
    $user = $user ?? auth()->user();
@endphp

<div x-data="{ navOpen: false }" class="min-h-screen bg-gray-50">
    {{-- Sidebar (desktop) --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col border-r border-gray-200 bg-white lg:flex xl:w-80">
        <div class="flex flex-col items-center px-6 pb-4 pt-6 text-center">
            <a href="{{ route('home') }}" class="block">
                <img src="{{ asset('images/auth/gclogoWtagline.png') }}" alt="GC MarketPlace" class="mx-auto block h-auto w-44 xl:w-52">
            </a>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4" aria-label="Navigation">
            @foreach($nav as $item)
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

        {{-- Sidebar Footer Slot --}}
        <div class="space-y-2 border-t border-gray-100 p-4">
            {{ $sidebarFooter }}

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
                    aria-controls="mobile-nav"
                    aria-label="Toggle navigation"
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 lg:hidden"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <p class="truncate text-lg font-bold text-gray-900 sm:text-xl">{{ $title ?? $brandLabel }}</p>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <form method="GET" action="{{ route('products.index') }}" class="relative hidden md:block" role="search">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center pl-3">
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
                            <p class="truncate text-sm font-bold text-gray-900">{{ $user?->name ?? 'User' }}</p>
                            <p class="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-brand">{{ $brandLabel }}</p>
                        </div>
                        <div class="p-1.5">
                            <a href="{{ route('profile.edit') }}" @click="open = false" class="block w-full rounded-lg px-3 py-2 transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                <span class="flex items-start gap-3">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="block text-sm font-semibold text-gray-900">Your Profile</span>
                                </span>
                            </a>
                            {{-- Mode/Role specific links will be injected by the layout wrapper --}}
                            {{ $accountLinks ?? '' }}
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
            id="mobile-nav"
            x-show="navOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="z-20 border-b border-gray-200 bg-white px-4 py-3 lg:hidden"
        >
            <form method="GET" action="{{ route('products.index') }}" role="search" class="relative mb-2">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="search" name="q" placeholder="Search products..." aria-label="Search products" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none focus:border-brand focus:ring-brand">
                </form>
                <nav class="grid grid-cols-3 gap-2" aria-label="Navigation">
                    @foreach($nav as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}" @click="navOpen = false" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-center text-[11px] font-semibold {{ $active ? 'bg-brand text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        {{-- Main content --}}
        <main class="relative flex-1">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
                <img src="{{ asset('images/auth/bg-pattern.webp') }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover object-center opacity-60">
                <div class="absolute inset-0 bg-white/80"></div>
            </div>
            <div class="relative mx-auto w-full max-w-[92rem] p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </div>
        </main>

        {{ $toastSlot ?? '' }}
    </div>
</div>
