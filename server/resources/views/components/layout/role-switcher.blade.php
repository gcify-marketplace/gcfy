{{-- Dev Role Switcher. Renders ONLY for the developer demo account (demo tool). --}}
@if (\App\Models\User::devOverrideAllowed(auth()->user()))
@php
    // Mirror the header's effective-role resolution so the label matches the navbar.
    $switcherRoles = ['guest' => 1, 'buyer' => 1, 'seller' => 1, 'vendor' => 1, 'admin' => 1, 'developer' => 1];
    $canUseDevOverride = true;
    $role = auth()->user()->role ?? 'buyer';
    $mode = session('mode', 'buyer');
    $as = $canUseDevOverride && request()->has('as') && array_key_exists(request('as'), $switcherRoles) ? request('as') : null;
    if ($as !== null) {
        $role = $as;
        $mode = $as === 'seller' ? 'seller' : ($as === 'guest' ? 'guest' : 'buyer');
    }
    $activeRole = ($mode === 'seller' || $role === 'seller') ? 'Seller' : ucfirst($role);
@endphp
<div
    x-data="{ open: false }"
    class="fixed z-[100] flex flex-col items-start gap-2"
    style="left: 0.75rem; bottom: calc(4.75rem + env(safe-area-inset-bottom, 0px));"
>
    {{-- Floating Action Button --}}
    <button
        @click="open = !open"
        class="w-10 h-10 rounded-full bg-brand text-white shadow-2xl flex items-center justify-center border-2 border-white/20 group"
        aria-label="Role Switcher"
    >
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
        </svg>
        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    {{-- Options Panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="bg-white rounded-2xl shadow-2xl border border-gray-200 p-3 w-56"
    >
        <div class="px-3 py-2 border-b border-gray-100 mb-2 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dev Role Switcher</span>
            {{-- Current active role (developer preview) --}}
            <span class="rounded-full bg-brand/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand">Current: {{ $activeRole }}</span>
        </div>

        <div class="flex flex-col gap-1">
            @php
                $roles = [
                    ['id' => 'guest', 'label' => 'Guest', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['id' => 'buyer', 'label' => 'Buyer', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['id' => 'seller', 'label' => 'Seller', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                    ['id' => 'vendor', 'label' => 'Vendor', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['id' => 'admin', 'label' => 'Admin', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['id' => 'developer', 'label' => 'Developer', 'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
                ];
            @endphp

            @foreach($roles as $r)
                <a
                    href="{{ request()->fullUrlWithQuery(['as' => $r['id']]) }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-brand hover:text-white transition-all group"
                >
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $r['icon'] }}"></path>
                    </svg>
                    {{ $r['label'] }}
                </a>
            @endforeach
        </div>

        <div class="mt-3 pt-3 border-t border-gray-100 text-center">
            <span class="text-[10px] text-gray-400">Development Tool Only</span>
        </div>
    </div>
</div>
@endif
