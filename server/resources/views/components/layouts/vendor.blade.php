{{--
    Vendor Hub Layout (vendor-only pages).

    Access: routes require auth + verified email, and vendor accounts must be approved
    (vendor.approved middleware). Every page and action reads only the logged-in user's OWN
    store (Vendor\HubController / App\Support\VendorHub): there is no store id in the URL,
    so nobody can open or change another vendor's data.
--}}
@props(['title' => null, 'unreadCount' => 0])

@php
    $canUseDevOverride = \App\Models\User::devOverrideAllowed(auth()->user());
    $asVendor = $canUseDevOverride && request()->query('as') === 'vendor';
    $canAccessVendorHub = auth()->check() && auth()->user()->hasVerifiedEmail();
    $user = auth()->user();
    $userInitial = $user && ! empty($user->name) ? mb_strtoupper(mb_substr(trim($user->name), 0, 1)) : 'V';
    $navItems = [
        ['label' => 'Overview', 'route' => 'vendor.dashboard', 'match' => 'vendor.dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 0m-2-0v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
        ['label' => 'My Products', 'route' => 'vendor.products', 'match' => 'vendor.products', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
        ['label' => 'Inventory', 'route' => 'vendor.inventory', 'match' => 'vendor.inventory', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
        ['label' => 'Orders', 'route' => 'vendor.orders', 'match' => 'vendor.orders', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>'],
        ['label' => 'Promotions', 'route' => 'vendor.promotions', 'match' => 'vendor.promotions', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-5.172 5.172a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 11V6a3 3 0 013-3z"/>'],
        ['label' => 'Messages', 'route' => 'vendor.messages', 'match' => 'vendor.messages', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>'],
        ['label' => 'Reviews', 'route' => 'vendor.reviews', 'match' => 'vendor.reviews', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
        ['label' => 'Payouts', 'route' => 'vendor.payouts', 'match' => 'vendor.payouts', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>'],
        ['label' => 'Store Settings', 'route' => 'vendor.store-settings', 'match' => 'vendor.store-settings', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1.5-5h15L21 9m-18 0h18M5 9v11a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V9"/>'],
        ['label' => 'User Settings', 'route' => 'vendor.user-settings', 'match' => 'vendor.user-settings', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
    ];
@endphp

<x-layouts.base :show-back-to-top="false" :title="(isset($title) && $title ? $title.' · Vendor Hub · ' : 'Vendor Hub · ').config('app.name', 'GCfy')">
    @if (! $canAccessVendorHub)
        {{-- Access denied (stub; routes also require auth + verified email). --}}
        <div class="min-h-screen flex flex-col items-center justify-center px-6 py-20 text-center">
            <div class="w-full max-w-md rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-brand">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h1 class="mt-5 text-2xl font-black tracking-tight text-gray-900">Vendors only</h1>
                <p class="mt-2 text-sm leading-relaxed text-gray-500">The Vendor Hub is available to verified Gordon College business partners. Sign in with your partner account to continue.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex text-sm font-semibold text-gray-500 transition hover:text-gray-700">Back to Marketplace &rarr;</a>
            </div>
        </div>
    @else
        <x-dashboard.shell
            :nav="$navItems"
            :brandLabel="'Vendor Hub'"
            :title="$title ?? null"
            :user="$user"
            :userInitial="$userInitial"
            :unreadCount="$unreadCount"
        >
            <x-slot name="sidebarFooter">
                {{-- Real status: a suspended store or account shows Suspended, a pending account Pending. --}}
                <x-vendor.store-status :status="($user?->store?->status === 'suspended' || $user?->status === 'suspended') ? 'suspended' : ($user?->status === 'pending' ? 'pending' : 'active')" />
            </x-slot>
            <x-slot name="toastSlot">
                <x-seller.toast />
            </x-slot>
            {{ $slot }}
        </x-dashboard.shell>
    @endif
</x-layouts.base>
