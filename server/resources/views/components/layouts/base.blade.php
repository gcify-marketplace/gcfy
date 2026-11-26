@props(['showBackToTop' => true, 'title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <script>document.documentElement.classList.add('js');</script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>{{ $title ?? config('app.name', 'GCfy') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/GCfyLogoEMBLEM.svg') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/favicon-180.png') }}">

        {{-- Page-transition cover guard: if the previous page actually showed the loading buffer,
             start this page covered (white overlay + dots) from first paint, then page-transition.js fades it out. --}}
        <script id="gcfy-cover-guard">
            try {
                var t = sessionStorage.getItem('gcfy-leaving');
                if (t && (Date.now() - Number(t)) < 10000) {
                    document.documentElement.classList.add('gcfy-covered');
                }
                sessionStorage.removeItem('gcfy-leaving');
            } catch (e) { /* storage blocked: page renders normally, no cover */ }
        </script>

        <link rel="preload" as="image" href="{{ asset('images/auth/bg-pattern.webp') }}" fetchpriority="high">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://fonts.bunny.net/figtree/files/figtree-latin-400-normal.woff2">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://fonts.bunny.net/figtree/files/figtree-latin-700-normal.woff2">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://fonts.bunny.net/figtree/files/figtree-latin-800-normal.woff2">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://fonts.bunny.net/figtree/files/figtree-latin-900-normal.woff2">
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
        <style>
            @view-transition { navigation: auto; }
            /* Keep the page shell (navbar, background, body) still during navigation */
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation: none;
                mix-blend-mode: normal;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 flex min-h-screen flex-col">
        {{-- Fixed full-screen background layer (defined once for the entire app) --}}
        <div class="fixed inset-0 -z-10 pointer-events-none [transform:translateZ(0)] will-change-transform"
             style="background-image: url('{{ asset('images/auth/bg-pattern.webp') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;"></div>

        {{ $slot }}

        {{-- Mobile tab bar spacer (bar is fixed; reserves bottom height) --}}
        <div aria-hidden="true" class="md:hidden" style="height: calc(4.5rem + env(safe-area-inset-bottom, 0px));"></div>

        {{-- Global page-transition overlay (see resources/js/page-transition.js) --}}
        <x-ui.page-loader />

        <x-layout.bottom-bar />

        {{-- Global Back-to-top button --}}
        @if($showBackToTop)
        <div x-data="{ show: false }" @scroll.window="show = window.scrollY > 400"
             class="fixed z-50 right-3 md:right-6" style="bottom: var(--back-to-top-bottom, calc(4.5rem + env(safe-area-inset-bottom, 0px)));">
            <button x-show="show" x-cloak x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    aria-label="Back to top"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-white shadow-lg transition-all duration-200 hover:bg-brand/90 active:scale-95">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
            </button>
        </div>
        @endif

        @stack('scripts')
    </body>
</html>