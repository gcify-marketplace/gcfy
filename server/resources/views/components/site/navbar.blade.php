{{-- x-data="toggle" = reusable open/close state from resources/js/alpine/toggle.js --}}
<header class="bg-[#008F4C] text-white" x-data="toggle">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

        {{-- TODO(manual): replace the text with the GCfy logo image --}}
        <a href="{{ route('home') }}" class="text-xl font-semibold">GCfy</a>

        {{-- Desktop links (hidden on mobile via "hidden md:flex") --}}
        <nav class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('products.index') }}" class="hover:underline">Products</a>
            <a href="#" class="hover:underline">Organizations</a>
            <a href="#" class="hover:underline">Vendors</a>
            <a href="#" class="hover:underline">About Us</a>
        </nav>

        <div class="hidden md:flex items-center gap-4 text-sm">
            {{-- Cart: placeholder link, no count badge until backend provides it --}}
            <a href="#" aria-label="Shopping cart" class="hover:opacity-80">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-8H5.4M7 13L5.4 5M7 13l-2 6h13M9 21a1 1 0 100-2 1 1 0 000 2zm9 0a1 1 0 100-2 1 1 0 000 2z" />
                </svg>
            </a>

            @auth
                {{-- Own x-data scope: this dropdown opens/closes independently of the mobile menu --}}
                <div class="relative" x-data="toggle" @click.outside="open = false">
                    <button type="button" @click="toggle()" class="hover:underline">
                        {{ Auth::user()->name }}
                    </button>
                    <div x-show="open" x-cloak
                         class="absolute right-0 mt-2 w-44 rounded bg-white text-gray-900 shadow-lg py-1">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">Dashboard</a>
                        {{-- ROLE-CONDITIONAL (later): Seller / Vendor Dashboard links.
                             Needs a role field on User. Not built yet. --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Log in</a>
                <a href="{{ route('register') }}" class="rounded bg-white px-3 py-1 text-brand font-medium hover:bg-gray-100">Register</a>
            @endauth
        </div>

        {{-- Mobile hamburger (visible below md) --}}
        <button type="button" class="md:hidden" @click="toggle()" aria-label="Toggle menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak class="md:hidden border-t border-white/20 px-4 py-3 space-y-2 text-sm">
        <a href="{{ route('catalog.index') }}" class="block">Products</a>
        <a href="#" class="block">Organizations</a>
        <a href="#" class="block">Vendors</a>
        <a href="#" class="block">About Us</a>
        <a href="#" class="block">Cart</a>
        @auth
            <a href="{{ route('profile.edit') }}" class="block">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block">Log in</a>
            <a href="{{ route('register') }}" class="block">Register</a>
        @endauth
    </div>
</header>
