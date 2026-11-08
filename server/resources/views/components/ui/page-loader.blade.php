{{-- Page-transition overlay + gentle main fade. Never visible unless JS (or the covered class) reveals it. --}}
<style>
    @media (prefers-reduced-motion: no-preference) {
        /* Every page fade-in: opacity only (a transform would break fixed/sticky children such as the checkout bar). */
        main { animation: gcfyMainFade 400ms ease-out; }
        @keyframes gcfyMainFade { from { opacity: 0; } to { opacity: 1; } }

        /* Covered arrival (set by #gcfy-cover-guard): start fully covered with dots. */
        html.gcfy-covered #page-loader { opacity: 1; }
        html.gcfy-covered #page-loader [data-dots] { opacity: 1; }
        /* Failsafe: even if page-transition.js is blocked, the cover dissolves by itself after 3s. */
        html.gcfy-covered #page-loader { animation: gcfyCoverFailsafe 3s ease forwards; }
        @keyframes gcfyCoverFailsafe { 0%, 80% { opacity: 1; } 100% { opacity: 0; } }
    }
</style>
<div id="page-loader" role="status" aria-label="Loading"
     class="fixed inset-0 z-[100] bg-white flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-150">
    {{-- Three dots, shown only while the page is covered or buffering on a slow connection. --}}
    <div data-dots class="flex items-end gap-2 opacity-0 transition-opacity duration-200" aria-hidden="true">
        <span class="w-4 h-4 rounded-full bg-brand animate-bounce" style="animation-delay: -0.3s"></span>
        <span class="w-4 h-4 rounded-full bg-brand animate-bounce" style="animation-delay: -0.15s"></span>
        <span class="w-4 h-4 rounded-full bg-brand animate-bounce"></span>
    </div>
</div>
