<x-layouts.base>
    <style>
        /* Only the named content card animates */
        ::view-transition-old(about-card),
        ::view-transition-new(about-card) {
            animation-duration: 0.35s;
            animation-timing-function: ease-out;
        }
        ::view-transition-old(about-card) {
            animation-name: aboutCardOut;
        }
        ::view-transition-new(about-card) {
            animation-name: aboutCardIn;
        }
        @keyframes aboutCardOut {
            from { opacity: 1; transform: translateY(0); }
            to   { opacity: 0; transform: translateY(-12px); }
        }
        @keyframes aboutCardIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="sticky top-0 z-40">
        <x-layout.header />
    </div>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-layout.footer />

    {{-- Global messenger dock (shared) --}}
    <x-messaging.messenger />

    @if (\App\Models\User::devOverrideAllowed(auth()->user()))
        <x-layout.role-switcher />
    @endif
</x-layouts.base>