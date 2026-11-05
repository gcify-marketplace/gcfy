@props(['overlay' => false])

@php
    $navItems = [
        ['label' => 'Products', 'href' => route('products.index'), 'children' => [
            ['label' => 'Tech Items', 'href' => route('products.index', ['category' => 'Tech Items'])],
            ['label' => 'School Supplies', 'href' => route('products.index', ['category' => 'School Supplies'])],
            ['label' => 'School Uniform', 'href' => route('products.index', ['category' => 'School Uniform'])],
            ['label' => 'School Books', 'href' => route('products.index', ['category' => 'School Books'])],
            ['label' => 'Digital Services', 'href' => route('products.index', ['category' => 'Digital Services'])],
        ]],
        ['label' => 'Organizations', 'href' => '#', 'children' => [
            ['label' => '[Org 1]', 'href' => '#'],
            ['label' => '[Org 2]', 'href' => '#'],
        ]],
        ['label' => 'Vendors', 'href' => '#', 'children' => [
            ['label' => '[Vendor 1]', 'href' => '#'],
            ['label' => '[Vendor 2]', 'href' => '#'],
        ]],
        ['label' => 'About Us', 'href' => route('about'), 'children' => [
            ['label' => 'About Us', 'href' => route('about')],
            ['label' => 'Academic Integrity', 'href' => route('academic-integrity')],
            ['label' => 'Blog', 'href' => route('blog')],
            ['label' => 'Legal', 'href' => route('about.legal')],
            ['label' => 'Terms', 'href' => route('about.terms')],
            ['label' => 'Privacy Policy', 'href' => route('about.privacy')],
            ['label' => 'Cookie Settings', 'href' => route('about.cookie-settings')],
            ['label' => 'Cookie Statement', 'href' => route('about.cookie-statement')],
            ['label' => 'Copyright & DSA', 'href' => route('about.copyright')],
        ]],
    ];
    $searchPlaceholder = '[Search products, services...]';
@endphp

{{--
    The navbar is absolute when overlay=true to sit on top of the hero.
    Otherwise it is relative to push content down.
--}}
@php
    // Fallback: home page is always an overlay navbar even if the attribute is not passed.
    $isOverlay = $overlay || request()->routeIs('home');
@endphp
<nav
    x-data="toggle"
    aria-label="[Main navigation]"
    class="{{ $isOverlay ? 'absolute inset-x-0 top-0 z-30' : 'relative' }} w-full transition-colors duration-300 {{ $isOverlay ? 'bg-brand/80 backdrop-blur' : 'bg-brand' }} text-white"
>
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-16 h-20 flex items-center gap-4">


        {{-- Logo Block --}}
        <a href="{{ route('home') }}" class="shrink-0 group">
            <img src="{{ asset('images/landingPage/GCfy Logo white.png') }}" alt="[Logo alt]" class="h-12 lg:h-14 w-auto shrink-0">
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-8 ml-4">
            @foreach($navItems as $item)
                @if(empty($item['children']))
                    <a href="{{ $item['href'] }}" class="px-3 py-2 rounded-md hover:bg-white/10 transition-colors font-medium text-sm lg:text-base focus-visible:ring-2 focus-visible:ring-white">
                        {{ $item['label'] }}
                    </a>
                @else
                    <x-dropdown align="left">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-1 px-3 py-2 rounded-md hover:bg-white/10 transition-colors font-medium text-sm lg:text-base focus-visible:ring-2 focus-visible:ring-white">
                                {{ $item['label'] }}
                                <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="w-48 py-2 text-gray-800">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['href'] }}" class="block px-4 py-2 text-sm hover:bg-gray-100 transition-colors">
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </x-slot>
                    </x-dropdown>
                @endif
            @endforeach
        </nav>

        {{-- Search Field --}}
        <form method="GET" action="{{ route('products.index') }}" class="hidden md:flex flex-1 max-w-xl mx-6 items-center relative group">
            <input
                type="search"
                name="q"
                placeholder="{{ $searchPlaceholder }}"
                aria-label="[Search placeholder]"
                class="w-full pl-10 pr-4 h-11 rounded-full bg-white/20 border border-white/30 text-white placeholder:text-white/60 focus:bg-white/30 focus:ring-2 focus:ring-white/50 outline-none transition-all text-sm {{-- TODO(manual): size --}}"
            >
            <button type="submit" aria-label="[Search button]" class="absolute left-3 text-white/70 group-focus-within:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>

        {{-- Auth / User Controls --}}
        <div class="flex items-center gap-2 ml-auto">
                @guest
                    {{-- ROLE: guest --}}
                    <a href="{{ route('login') }}" class="hidden sm:block px-3 py-2 text-sm font-medium hover:text-white/80 transition-colors">Log in</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-white text-brand rounded-full hover:bg-gray-100 transition-colors shadow-sm">Register</a>
                @endguest

                @auth
                    {{-- ROLE: auth --}}
                    <a href="#" aria-label="[Notifications]" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 transition-colors relative {{-- TODO(manual): size --}}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full ring-2 ring-brand"></span>
                    </a>
                    <a href="#" aria-label="[Cart]" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 transition-colors relative {{-- TODO(manual): size --}}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </a>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center focus:ring-2 focus:ring-white rounded-full overflow-hidden w-10 h-10 border-2 border-white/30 hover:border-white transition-all">
                                @if(auth()->user()->name)
                                    <div class="w-full h-full bg-white/20 flex items-center justify-center text-sm font-bold">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @else
                                    <svg class="w-6 h-6 text-white/70" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                @endif
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="w-48 py-2 text-gray-800">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">{{ '[Profile]' }}</a>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">{{ '[Dashboard]' }}</a>
                                <hr class="my-1 border-gray-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 transition-colors">
                                        {{ '[Logout]' }}
                                    </button>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button
                @click="toggle()"
                aria-label="[Toggle Menu]"
                class="lg:hidden p-2 rounded-md hover:bg-white/10 transition-colors"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="lg:hidden absolute inset-x-0 top-20 bg-brand border-t border-white/10 shadow-xl"
    >
        <div class="px-4 py-6 space-y-6">
            {{-- Mobile Search --}}
            <form method="GET" action="{{ route('products.index') }}" class="relative">
                <input
                    type="search"
                    name="q"
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full pl-10 pr-4 py-3 rounded-full bg-white/10 border border-white/20 text-white placeholder:text-white/60 outline-none focus:ring-2 focus:ring-white/50"
                >
                <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-white/70">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>

            {{-- Mobile Nav Links --}}
            <div class="grid grid-cols-1 gap-4">
                @foreach($navItems as $item)
                    @if(empty($item['children']))
                        <a href="{{ $item['href'] }}" class="block py-2 text-lg font-medium text-white hover:text-white/80 transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <div x-data="{ open: false }">
                            <button
                                @click="open = !open"
                                class="flex items-center justify-between w-full py-2 text-lg font-medium"
                            >
                                {{ $item['label'] }}
                                <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak class="pl-4 mt-2 space-y-2 border-l-2 border-white/20">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['href'] }}" class="block py-2 text-white/70 hover:text-white transition-colors">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Mobile Auth --}}
            <div class="pt-6 border-t border-white/10 flex flex-col gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-center py-3 rounded-full border border-white/30 hover:bg-white/10 transition-colors font-medium">Log in</a>
                    <a href="{{ route('register') }}" class="text-center py-3 rounded-full bg-white text-brand font-bold hover:bg-gray-100 transition-colors">Register</a>
                @endguest

                @auth
                    <div class="flex justify-around items-center py-2">
                        <a href="#" class="flex flex-col items-center gap-1 opacity-80 hover:opacity-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span class="text-xs">[Notifications]</span>
                        </a>
                        <a href="#" class="flex flex-col items-center gap-1 opacity-80 hover:opacity-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span class="text-xs">[Cart]</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 opacity-80 hover:opacity-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-xs">[Profile]</span>
                        </a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-full bg-red-500/20 text-red-200 font-medium hover:bg-red-500/30 transition-colors">
                            {{ '[Logout]' }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
