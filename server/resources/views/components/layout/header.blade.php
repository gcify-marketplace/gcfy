@php
    // Role/mode are injected by the view composer using RoleResolver (see AppServiceProvider).
    $userName = auth()->check() ? (auth()->user()->name ?? '') : '';

    // Route pattern -> parent label (for active parent highlighting + aria-current).
    $activeNav = match (true) {
        request()->routeIs('products.*')                                    => 'Products',
        request()->routeIs('vendors.*') || request()->routeIs('vendor.show') => 'Vendors',
        request()->routeIs('organizations.*')                                => 'Organizations',
        request()->routeIs('about') || request()->routeIs('about.*')         => 'About Us',
        default                                                              => null,
    };

    $isVendor = $role === 'vendor';
    $ownVendorId = auth()->user()?->ownedVendorId();

    // Departments listed under "Organizations" in the navbar.
    // 'dept' matches the section keys in organization/index.blade.php, so the
    // link opens that section when the directory page loads.
    $organizationDepartments = [
        ['label' => 'Hospitality and Tourism (CTHM)', 'dept' => 'cthm'],
        ['label' => 'Business and Accounting (CBA)', 'dept' => 'cba'],
        ['label' => 'Computer Studies (CCS)', 'dept' => 'ccs'],
        ['label' => 'Allied Health Studies (CAHS)', 'dept' => 'cahs'],
        ['label' => 'Education, Arts and Sciences (CEAS)', 'dept' => 'ceas'],
        ['label' => 'Other Organizations', 'dept' => 'other'],
    ];

    $activeDept = request()->routeIs('organizations.*') ? request('dept') : null;

    $urlMatch = fn (string $routeName) => request()->routeIs($routeName);
    $fullUrlMatch = fn (string $url) => url()->current() === $url || request()->fullUrl() === $url;

    $navItems = [
        ['label' => 'Products', 'href' => route('products.index'), 'active' => $activeNav === 'Products', 'children' => [
            ['label' => 'All Products', 'desc' => 'Everything listed on GCfy', 'href' => route('products.index'), 'match' => $urlMatch('products.index') && ! request('category'), 'icon' => 'all'],
            ['label' => 'School Uniform', 'desc' => 'Uniform and PE clothing', 'href' => route('products.index', ['category' => 'School Uniform']), 'match' => $urlMatch('products.index') && request('category') === 'School Uniform', 'icon' => 'uniform'],
            ['label' => 'Electronics', 'desc' => 'Tech and computer parts', 'href' => route('products.index', ['category' => 'Tech Items']), 'match' => $urlMatch('products.index') && request('category') === 'Tech Items', 'icon' => 'chip'],
            ['label' => 'Books', 'desc' => 'Textbooks and reviewers', 'href' => route('products.index', ['category' => 'School Books']), 'match' => $urlMatch('products.index') && request('category') === 'School Books', 'icon' => 'book'],
            ['label' => 'School Supplies', 'desc' => 'Notebooks and drafting sets', 'href' => route('products.index', ['category' => 'School Supplies']), 'match' => $urlMatch('products.index') && request('category') === 'School Supplies', 'icon' => 'pencil'],
        ]],
        ['label' => 'Vendors', 'href' => route('vendors.index'), 'active' => $activeNav === 'Vendors', 'children' => [
            ['label' => 'All Vendors', 'desc' => 'Directory of verified campus vendors', 'href' => route('vendors.index'), 'match' => $urlMatch('vendors.index'), 'icon' => 'store'],
            ['label' => 'Vendor Products', 'desc' => 'Live offers and stock lists', 'href' => route('vendors.products'), 'match' => $urlMatch('vendors.products'), 'icon' => 'tag'],
            ...($isVendor ? [] : [[
                'label' => 'Apply for Vendor', 'desc' => 'Get your shop listed - coming soon',
                'href' => route('vendors.products'), 'match' => false, 'icon' => 'megaphone',
                'note' => 'Placeholder - no application flow yet',
            ]]),
        ]],
        ['label' => 'Organizations', 'href' => route('organizations.index'), 'active' => $activeNav === 'Organizations', 'children' => array_values(array_filter(array_merge([
            ['label' => 'All Organizations', 'desc' => 'Every org on campus', 'href' => route('organizations.index'), 'match' => $urlMatch('organizations.index') && ! $activeDept, 'icon' => 'building'],
        ], array_map(fn ($d) => [
            'label' => $d['label'], 'desc' => null,
            'href' => route('organizations.index', ['dept' => $d['dept']]).'#dept-'.$d['dept'],
            'match' => $urlMatch('organizations.index') && $activeDept === $d['dept'],
            'icon' => 'building', 'dept' => $d['dept'],
        ], $organizationDepartments))))],
        ['label' => 'About Us', 'href' => route('about'), 'active' => $activeNav === 'About Us', 'children' => [
            ['label' => 'About Us', 'desc' => null, 'href' => route('about'), 'match' => $urlMatch('about'), 'icon' => 'info'],
            ['label' => 'Academic Integrity', 'desc' => null, 'href' => route('academic-integrity'), 'match' => $urlMatch('academic-integrity'), 'icon' => 'shield'],
            ['label' => 'Terms & Agreement', 'desc' => null, 'href' => route('about.terms'), 'match' => $urlMatch('about.terms'), 'icon' => 'document'],
            ['label' => 'Privacy Policy', 'desc' => null, 'href' => route('about.privacy'), 'match' => $urlMatch('about.privacy'), 'icon' => 'lock'],
            ['label' => 'Cookie Settings', 'desc' => null, 'href' => route('about.cookie-settings'), 'match' => $urlMatch('about.cookie-settings'), 'icon' => 'cookie'],
            ['label' => 'Contact Support', 'desc' => null, 'href' => '#', 'match' => false, 'icon' => 'mail', 'note' => 'Placeholder - support inbox coming soon'],
        ]],
    ];

    $searchPlaceholder = 'Search products, services...';

    // Icon set used by the dropdown panels (24px, stroke-based, currentColor).
    $icons = [
        'all' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'uniform' => 'M12 3l8 4-2 5-3-1v10H9V11l-3 1-2-5 8-4z',
        'chip' => 'M9 3v3m6-3v3M9 18v3m6-3v3M3 9h3m-3 6h3m12-6h3m-3 6h3M7 7h10v10H7zM10 10h4v4h-4z',
        'book' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.864 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'pencil' => 'M3 17.25V21h3.75L17.81 9.94a2 2 0 00-2.83-2.83L3.94 18.19zM14.5 6.5l2 2',
        'store' => 'M3 9l1.5-5h15L21 9m-18 0h18M5 9v11a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V9',
        'tag' => 'M7 7h.01M3 11.5V4a1 1 0 011-1h7.5L21 12.5a2 2 0 010 2.83l-5.66 5.66a2 2 0 01-2.83 0L3 11.34V11.5z',
        'megaphone' => 'M3 11l18-5v12L3 13v-2zM11.6 16.8a3 3 0 11-5.8-1.6',
        'building' => 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1M9 17h1m4 0h1',
        'products' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'info' => 'M12 8h.01M12 12v5m9-5a9 9 0 11-18 0 9 9 0 0118 0z',
        'shield' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'document' => 'M9 12h6M9 16h6M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9l-6-6z',
        'lock' => 'M5 11h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2zm2-4V7a3 3 0 016 0v4',
        'cookie' => 'M12 2a10 10 0 1010 10 4 4 0 01-5-5 4 4 0 01-5-5zM8.5 10.5h.01M14.5 14.5h.01M12 17.5h.01',
        'mail' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'profile' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        'orders' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        'switch' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
        'chart' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
        'store-front' => 'M3 9l1.5-5h15L21 9m-18 0h18M5 9v11a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V9',
        'chat' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
        'edit' => 'M16.862 4.487l1.688-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z',
        'terminal' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
        'logout' => 'M17 16l4-4m0 0l-4-4m4 4H9m4 6a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h5a2 2 0 012 2v1',
    ];

    $accountRoles = [
        'buyer' => ['label' => 'Buyer', 'icon' => 'text-role-buyer'],
        'seller' => ['label' => 'Seller', 'icon' => 'text-role-seller'],
        'vendor' => ['label' => 'Vendor', 'icon' => 'text-role-vendor'],
        'admin' => ['label' => 'Admin', 'icon' => 'text-role-admin'],
        'developer' => ['label' => 'Developer', 'icon' => 'text-role-developer'],
    ];

    $accountRole = ($mode === 'seller' || $role === 'seller') ? 'seller' : $role;

    if ($canUseDevOverride && request()->has('as') && array_key_exists(request('as'), $accountRoles)) {
        $accountRole = request('as');
    }

    $account = $accountRoles[$accountRole] ?? $accountRoles['buyer'];

    // Account menu items, grouped. Log out is appended last in markup.
    $accountMenu = match ($accountRole) {
        'seller' => [
            ['label' => 'Seller Hub', 'desc' => 'Dashboard, products and inventory', 'href' => route('seller.dashboard'), 'match' => $urlMatch('seller.dashboard'), 'icon' => 'chart'],
            ['label' => 'Profile', 'desc' => null, 'href' => route('profile.edit'), 'match' => $urlMatch('profile.edit'), 'icon' => 'profile'],
            ['label' => 'Messages', 'desc' => 'Buying and selling chats', 'href' => route('messages.index'), 'match' => $urlMatch('messages.index'), 'icon' => 'chat'],
        ],
        'vendor' => [
            ['label' => 'My Store', 'desc' => 'Your storefront', 'href' => $ownVendorId ? route('vendor.show', $ownVendorId) : route('vendor.my-store'), 'match' => $urlMatch('vendor.show'), 'icon' => 'store-front'],
            ['label' => 'Edit Store', 'desc' => 'Store details inside your workspace', 'href' => route('vendor.store-settings'), 'match' => $urlMatch('vendor.store-settings'), 'icon' => 'edit'],
            ['label' => 'Messages', 'desc' => 'Buying and selling chats', 'href' => route('messages.index'), 'match' => $urlMatch('messages.index'), 'icon' => 'chat'],
        ],
        'admin' => [
            ['label' => 'Admin Dashboard', 'desc' => 'Reports, user accounts and orders', 'href' => route('admin.home'), 'match' => $urlMatch('admin.*'), 'icon' => 'chart'],
            ['label' => 'Profile', 'desc' => null, 'href' => route('profile.edit'), 'match' => $urlMatch('profile.edit'), 'icon' => 'profile'],
        ],
        'developer' => [
            ['label' => 'Profile', 'desc' => 'Your account', 'href' => route('profile.edit'), 'match' => $urlMatch('profile.edit'), 'icon' => 'profile'],
            ['label' => 'Seller Hub', 'desc' => 'Dashboard, products and inventory', 'href' => route('seller.dashboard'), 'match' => $urlMatch('seller.dashboard'), 'icon' => 'chart'],
        ],
        default => [ // buyer
            ['label' => 'Profile', 'desc' => 'Your account and activity', 'href' => route('profile.edit'), 'match' => $urlMatch('profile.edit'), 'icon' => 'profile'],
            ['label' => 'Messages', 'desc' => 'Your chats with sellers', 'href' => route('messages.index'), 'match' => $urlMatch('messages.index'), 'icon' => 'chat'],
        ],
    };

@endphp

<nav
    x-data="{
        scrolled: false,
        mobileOpen: false,
        mobileSearchOpen: false,
        init() {
            this.$watch('mobileOpen', (v) => {
                document.documentElement.style.overflow = v ? 'hidden' : '';
                if (v) {
                    this.$nextTick(() => { this.$refs.mobilePanel?.querySelector('button')?.focus(); });
                }
            });
        },
    }"
    @scroll.window.throttle.100ms="scrolled = window.scrollY > 8"
    @keydown.escape.window="mobileSearchOpen = false"
    aria-label="Main navigation"
    :class="scrolled ? 'shadow-[0_6px_18px_-8px_rgba(0,0,0,0.45)]' : ''"
    class="relative w-full bg-brand text-white border-b border-white/10 transition-shadow duration-200 motion-reduce:transition-none"
>
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-16 h-14 lg:h-20 flex items-center gap-2 lg:gap-4">

        {{-- Logo Block --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="GCfy home">
            {{-- Mobile: shield-only crop (full horizontal logo is too wide for a compact bar) --}}
            <span class="flex items-center overflow-hidden lg:hidden" style="width: calc(2rem * 112 / 118); aspect-ratio: 112/118;">
                <img src="{{ asset('images/landingPage/GCfy Logo white.png') }}" alt="GC MarketPlace" class="h-8 w-auto max-w-none object-left object-contain">
            </span>
            {{-- Desktop: unchanged full logo --}}
            <img src="{{ asset('images/landingPage/GCfy Logo white.png') }}" alt="GCfy Logo" class="hidden h-14 w-auto shrink-0 lg:block">
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-1.5 ml-4" aria-label="Primary">
            @foreach($navItems as $item)
                <x-dropdown align="left" width="72" navigates>
                    <x-slot name="trigger">
                        <span class="flex items-center gap-1 rounded-lg px-3 py-2 transition-colors {{ $item['active'] ? 'bg-white/15 text-white' : 'text-white/90 hover:bg-white/10 hover:text-white' }}">
                            <a
                                href="{{ $item['href'] }}"
                                @if($item['active']) aria-current="page" @endif
                                class="rounded font-medium text-sm lg:text-base focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            >{{ $item['label'] }}</a>
                            <button
                                type="button"
                                :aria-expanded="open.toString()"
                                aria-haspopup="true"
                                :aria-label="'Toggle ' + @js($item['label']) + ' submenu'"
                                class="rounded p-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            >
                                <svg :class="open ? 'rotate-180' : ''" class="h-4 w-4 transition-transform duration-200 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </span>
                    </x-slot>
                    <x-slot name="content">
                        <div class="py-2 text-gray-800">
                            @foreach($item['children'] as $child)
                                @php $childActive = isset($child['match']) && $child['match']; @endphp
                                <a
                                    href="{{ $child['href'] }}"
                                    role="menuitem"
                                    @if($childActive) aria-current="page" @endif
                                    class="flex items-start gap-3 rounded-xl px-3 py-2.5 transition-colors {{ $childActive ? 'bg-brand/10 text-brand' : 'hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand' }}"
                                >
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $childActive ? 'text-brand' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$child['icon'] ?? 'all'] }}"/></svg>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold {{ $childActive ? 'text-brand' : 'text-gray-900' }}">{{ $child['label'] }}</span>
                                        @if(!empty($child['desc']))
                                            <span class="mt-0.5 block text-xs {{ $childActive ? 'text-brand/80' : 'text-gray-500' }}">{{ $child['desc'] }}</span>
                                        @endif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </x-slot>
                </x-dropdown>
            @endforeach
        </nav>

        {{-- Search Field --}}
        <form method="GET" action="{{ route('products.index') }}" class="hidden md:flex flex-1 max-w-xl mx-6 items-center relative group" role="search">
            <input
                type="search"
                name="q"
                maxlength="50"
                value="{{ mb_substr((string) request('q', ''), 0, 50) }}"
                placeholder="{{ $searchPlaceholder }}"
                aria-label="Search products"
                class="w-full pl-10 pr-4 h-11 rounded-full bg-white/20 border border-white/30 text-white placeholder:text-white/60 focus:bg-white/30 focus:ring-2 focus:ring-white/50 outline-none transition-all text-sm"
            >
            <button type="submit" aria-label="Search" class="absolute left-3 text-white/70 group-focus-within:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>

        {{-- Auth / User Controls --}}
        <div class="flex items-center gap-1.5 ml-auto">
            @if($role === 'guest')
                {{-- ROLE: guest --}}
                <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}" aria-label="Cart" title="Log in to view your cart" class="flex h-11 w-11 items-center justify-center rounded-full hover:bg-white/10 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </a>
                <a href="{{ route('login') }}" class="hidden sm:inline-flex sm:h-9 items-center justify-center whitespace-nowrap rounded-full px-3.5 text-sm font-medium leading-none hover:bg-white/10 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Log in</a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center whitespace-nowrap min-h-[44px] sm:min-h-0 sm:h-9 px-5 py-0 text-xs sm:text-sm font-semibold leading-none bg-white text-brand rounded-full shadow-sm btn-lift hover:bg-brand-light hover:text-brand active:scale-95 transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand">Register</a>
            @endif

            @if($role !== 'guest')
                {{-- ROLE: auth --}}
                <x-layout.notifications />
                <x-cart.mini-cart />

                @if ($mode === 'seller' || $role === 'seller')
                    {{-- ROLE: seller mode only --}}
                    <span class="text-xs bg-white/20 px-2 py-0.5 rounded font-medium">Seller Mode</span>
                @endif

                <x-dropdown align="right" width="80" panel-class="fixed right-2 top-14 left-auto mt-2 w-[min(17rem,calc(100vw-1.5rem))] origin-top-right rounded-2xl border border-gray-100 bg-white shadow-2xl ring-1 ring-black/5 z-50 sm:absolute sm:right-0 sm:top-auto">
                    <x-slot name="trigger">
                        <button
                            type="button"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="Account menu"
                            title="{{ $account['label'] }}{{ $userName ? ' - '.$userName : '' }}"
                            class="flex h-11 w-11 items-center justify-center rounded-full transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white xl:h-10 xl:w-auto xl:justify-start xl:gap-2 xl:pl-1 xl:pr-2"
                        >
                            <span class="relative flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-white/20">
                                <svg class="h-5 w-5 {{ $account['icon'] }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                {{-- Your own profile photo, when you have one (App\Support\Avatar). --}}
                                @if ($headerAvatar = \App\Support\Avatar::user(auth()->user()))
                                    <img src="{{ $headerAvatar }}" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                                @endif
                            </span>
                            <span class="hidden text-left xl:block">
                                <span class="block max-w-[10rem] truncate text-xs font-semibold leading-tight text-white">{{ $userName }}</span>
                                <span class="block text-[10px] font-medium uppercase tracking-wider text-white/70">{{ $account['label'] }}</span>
                            </span>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <div>
                            <div class="border-b border-gray-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-gray-900">{{ $userName }}</p>
                                <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-widest text-gray-500">{{ $account['label'] }}</p>
                            </div>

                            <div class="p-1.5">
                                @foreach($accountMenu as $item)
                                    <a
                                        href="{{ $item['href'] }}"
                                        @if($item['match']) aria-current="page" @endif
                                        class="block w-full rounded-lg px-3 py-2 transition-colors {{ $item['match'] ? 'bg-brand/10 text-brand' : 'hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand' }}"
                                    >
                                        <span class="flex items-start gap-3">
                                            <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $item['match'] ? 'text-brand' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$item['icon']] }}"/></svg>
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold {{ $item['match'] ? 'text-brand' : 'text-gray-900' }}">{{ $item['label'] }}</span>
                                                @if(!empty($item['desc']))
                                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $item['desc'] }}</span>
                                                @endif
                                            </span>
                                        </span>
                                    </a>
                                @endforeach

                                @if ($role === 'buyer' || $role === 'developer')
                                    <form method="POST" action="{{ route('seller.mode', ['mode' => $mode === 'seller' ? 'buyer' : 'seller']) }}">
                                        @csrf
                                        <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                            <span class="flex items-start gap-3">
                                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['switch'] }}"/></svg>
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-semibold text-gray-900">{{ $mode === 'seller' ? 'Switch to Buyer Mode' : 'Switch to Seller Mode' }}</span>
                                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $mode === 'seller' ? 'Browse and buy' : 'List and sell on GCfy' }}</span>
                                                </span>
                                            </span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="border-t border-gray-100"></div>

                            <div class="p-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                        <span class="flex items-start gap-3">
                                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['logout'] }}"/></svg>
                                            <span class="text-sm font-semibold text-red-600">Log Out</span>
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </x-slot>
                </x-dropdown>
            @endif
        </div>

        {{-- Mobile Search Toggle --}}
        <button
            type="button"
            @click="mobileSearchOpen = !mobileSearchOpen; if (mobileSearchOpen) $nextTick(() => $refs.mobileSearchInput?.focus())"
            :aria-expanded="mobileSearchOpen.toString()"
            aria-controls="mobile-search-bar"
            aria-label="Search"
            class="flex h-11 w-11 items-center justify-center rounded-full transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white lg:hidden"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>

        {{-- Mobile Menu Button --}}
        <button
            type="button"
            x-ref="hamburger"
            @click="mobileOpen = !mobileOpen"
            :aria-expanded="mobileOpen.toString()"
            aria-haspopup="true"
            aria-controls="mobile-menu-panel"
            aria-label="Toggle menu"
            class="flex h-11 w-11 items-center justify-center rounded-full transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white lg:hidden"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    {{-- Mobile Search Bar --}}
    <div
        id="mobile-search-bar"
        x-show="mobileSearchOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100 motion-reduce:transition-none"
        class="absolute inset-x-0 top-full z-50 border-t border-white/10 bg-brand/95 backdrop-blur shadow-xl sm:rounded-b-2xl lg:hidden"
    >
        <form method="GET" action="{{ route('products.index') }}" role="search" class="flex items-center gap-2 px-4 py-2">
            <input x-ref="mobileSearchInput" type="search" name="q" maxlength="50" value="{{ mb_substr((string) request('q', ''), 0, 50) }}" placeholder="Search products, services..." aria-label="Search products" class="h-11 w-full rounded-xl border border-white/20 bg-white/10 px-4 text-sm text-white placeholder:text-white/60 outline-none focus:ring-2 focus:ring-white/50">
            <button type="submit" aria-label="Search" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/20 transition-colors hover:bg-white/30"><svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
            <button type="button" @click="mobileSearchOpen = false" aria-label="Close search" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/10 transition-colors hover:bg-white/20"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </form>
    </div>

    {{-- Mobile Menu: backdrop + slide-in panel --}}
    <div x-show="mobileOpen" x-cloak @click="mobileOpen = false" class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>
    <aside
        id="mobile-menu-panel"
        x-show="mobileOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Menu"
        @keydown.escape.window="mobileOpen = false; $nextTick(() => $refs.hamburger?.focus())"
        :inert="!mobileOpen"
        :aria-hidden="(!mobileOpen).toString()"
        x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 translate-x-full"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-full"
        class="fixed inset-y-0 right-0 z-50 flex w-[88vw] max-w-sm flex-col overflow-y-auto rounded-l-2xl border-l border-white/10 bg-gradient-to-b from-neutral-950 via-neutral-900 to-brand text-white shadow-2xl lg:hidden"
        x-ref="mobilePanel"
    >
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 top-16 h-64 w-64 rounded-full bg-brand-light/20 blur-3xl"></div>
        <div class="flex items-center justify-between px-4 py-3">
            <span class="text-xs font-black uppercase tracking-[0.25em] text-white/70">Menu</span>
            <button
                type="button"
                @click="mobileOpen = false; $nextTick(() => $refs.hamburger?.focus())"
                aria-label="Close menu"
                class="flex h-11 w-11 items-center justify-center rounded-lg transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Role chip --}}
        <div class="flex items-center gap-3 px-4 pb-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20">
                <svg class="h-5 w-5 {{ $account['icon'] }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-bold">{{ $userName ?: 'Guest' }}</span>
                <span class="block text-[10px] font-semibold uppercase tracking-widest text-white/70">{{ $account['label'] }}</span>
            </span>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('products.index') }}" class="relative px-4 pb-3" role="search">
            <input
                type="search"
                name="q"
                maxlength="50"
                value="{{ mb_substr((string) request('q', ''), 0, 50) }}"
                placeholder="{{ $searchPlaceholder }}"
                aria-label="Search products"
                class="h-11 w-full rounded-xl border border-white/20 bg-white/10 pl-10 pr-4 text-sm text-white placeholder:text-white/60 outline-none focus:ring-2 focus:ring-white/50"
            >
            <button type="submit" aria-label="Search" class="absolute left-7 top-1/2 -translate-y-1/2 text-white/70">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>

        {{-- Accordion sections --}}
        <div class="flex-1 space-y-1 px-2">
            @foreach($navItems as $item)
                @php
                    $isActive = $item['active'];
                    $navIcon = match ($item['label']) {
                        'Products' => 'products',
                        'Vendors' => 'store-front',
                        'Organizations' => 'building',
                        'About Us' => 'info',
                        default => 'all',
                    };
                @endphp
                <div x-data="{ submenu: false }" class="rounded-xl">
                    <div class="flex items-center justify-between">
                        <a
                            href="{{ $item['href'] }}"
                            @if($isActive) aria-current="page" @endif
                            class="flex min-h-[44px] flex-1 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition-colors {{ $isActive ? 'text-white bg-white/15' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
                        >
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$navIcon] }}"/></svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                        <button
                            type="button"
                            @click="submenu = !submenu"
                            :aria-expanded="submenu.toString()"
                            :aria-label="'Toggle ' + @js($item['label']) + ' submenu'"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            <svg :class="submenu ? 'rotate-180' : ''" class="h-4 w-4 transition-transform duration-200 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </div>
                    <div x-show="submenu" x-cloak class="mb-1 ml-3 space-y-0.5 border-l-2 border-white/15 pl-2">
                        @foreach($item['children'] as $child)
                            @php $childActive = isset($child['match']) && $child['match']; @endphp
                            <a
                                href="{{ $child['href'] }}"
                                @if($childActive) aria-current="page" @endif
                                class="block rounded-lg px-3 py-2.5 text-sm transition-colors {{ $childActive ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                            >{{ $child['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Mobile auth block --}}
        <div class="safe-bottom border-t border-white/10 p-4">
            @if($role === 'guest')
                <a href="{{ route('login') }}" @click="mobileOpen = false" class="block rounded-full border border-white/30 py-3 text-center font-medium transition-colors hover:bg-white/10">Log in</a>
                <a href="{{ route('register') }}" @click="mobileOpen = false" class="mt-2 block rounded-full bg-white py-3 text-center font-bold text-brand transition-colors hover:bg-gray-100">Register</a>
            @else
                <div class="mb-2 flex items-center justify-around">
                    <a href="{{ route('profile.edit', ['tab' => 'notifications']) }}" @click="mobileOpen = false" class="flex h-11 w-11 flex-col items-center justify-center gap-0.5 rounded-lg p-1 opacity-80 transition-opacity hover:opacity-100" aria-label="Notifications">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="text-[10px] font-semibold uppercase tracking-wider opacity-90">Bell</span>
                    </a>
                    <a href="{{ route('cart.index') }}" @click="mobileOpen = false" class="flex h-11 w-11 flex-col items-center justify-center gap-0.5 rounded-lg p-1 opacity-80 transition-opacity hover:opacity-100" aria-label="Cart">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="text-[10px] font-semibold uppercase tracking-wider opacity-90">Cart</span>
                    </a>
                    @if($accountRole !== 'vendor')
                        <a href="{{ route('profile.edit') }}" @click="mobileOpen = false" class="flex h-11 w-11 flex-col items-center justify-center gap-0.5 rounded-lg p-1 opacity-80 transition-opacity hover:opacity-100" aria-label="Profile">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="text-[10px] font-semibold uppercase tracking-wider opacity-90">Profile</span>
                        </a>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-full bg-red-500/20 py-3 font-medium text-red-200 transition-colors hover:bg-red-500/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Log Out</button>
                </form>
            @endif
        </div>
    </aside>
</nav>
