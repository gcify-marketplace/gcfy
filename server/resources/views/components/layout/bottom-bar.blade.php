@php
    // Same RoleResolver the header uses via RoleComposer; this component has no composer of its own.
    $isVendor = \App\Support\RoleResolver::effectiveRole(auth()->user())['role'] === 'vendor';
    $ownVendorId = auth()->user()?->ownedVendorId();
    $accountHref = $isVendor
        ? ($ownVendorId ? route('vendor.show', $ownVendorId) : route('vendor.my-store'))
        : route('profile.edit');

    $tabs = [
        ['label' => 'Home', 'route' => 'home', 'match' => request()->routeIs('home'), 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Products', 'route' => 'products.index', 'match' => request()->routeIs('products.*'), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['label' => 'Cart', 'route' => 'cart.index', 'match' => request()->routeIs('cart.index'), 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
        ['label' => 'Account', 'href' => $accountHref, 'match' => $isVendor ? request()->routeIs('vendor.show') : request()->routeIs('profile.edit'), 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
@endphp

<nav aria-label="Primary mobile tabs" class="safe-bottom fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 backdrop-blur lg:hidden">
    <div class="grid h-14 grid-cols-4">
        @foreach($tabs as $tab)
            <a
                href="{{ $tab['href'] ?? route($tab['route']) }}"
                @if($tab['match']) aria-current="page" @endif
                class="flex min-h-[44px] flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors {{ $tab['match'] ? 'rounded-xl bg-brand/10 text-brand' : 'text-gray-500 hover:text-gray-900' }}"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $tab['icon'] }}"/></svg>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>