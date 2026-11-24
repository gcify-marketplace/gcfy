@php
    $routeVideo = asset('videos/built_Around.mp4');
    $routePoster = asset('videos/built_Around_poster.webp');

    $eyebrow = 'WHERE GCFY OPERATES';
    $heading = 'Built around Gordon College.';
    $paragraph = 'GCfy is not a global store. It lives between the places students already go: the GC Annex, the Main Campus, and Pag-asa Market. Meetups happen where you already are.';
@endphp

{{-- Background gradient: exact stops from the Figma design (not brand tokens on purpose).
     If the team adds these colors to tailwind.config.js later, replace the hex values. --}}
<section class="relative overflow-hidden w-full bg-[linear-gradient(to_left,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] py-12 lg:py-20 overflow-x-hidden">
    <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 box-border">
        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-700 ease-out">
            <div class="lg:grid lg:grid-cols-2 lg:items-end lg:gap-12">
                <div class="text-left">
                    <p class="text-xs uppercase tracking-[0.25em] text-white/60 mb-4"> {{-- TODO(manual): color --}}
                        {{ $eyebrow }}
                    </p>
                    <h2 class="mt-5 text-2xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        {{ $heading }}
                    </h2>
                </div>
                <p class="mt-7 lg:mt-0 text-base lg:text-lg text-white/70 leading-relaxed"> {{-- TODO(manual): color --}}
                    {{ $paragraph }}
                </p>
            </div>
        </div>
    </div>

    <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 box-border mt-10 lg:mt-14">
        {{-- Beginner note: muted + playsinline allow autoplay; preload="none" and the observer stop playback/download until the map is on screen. --}}
        <div class="relative w-full aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9] overflow-hidden rounded-2xl ring-1 ring-white/10 shadow-xl bg-gray-950">
            <video
                id="built-around-route-video"
                class="absolute inset-0 h-full w-full object-cover object-center"
                autoplay muted loop playsinline preload="none"
                poster="{{ $routePoster }}"
                aria-label="Animated route map from the GC Annex through the Main Campus to the market"
            >
                <source src="{{ $routeVideo }}" type="video/mp4">
            </video>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/60 via-black/20 to-transparent" aria-hidden="true"></div>
            <span class="absolute left-4 top-4 rounded-full bg-black/40 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur">Meetup route</span>
            <div class="absolute inset-x-0 bottom-0 bg-black/40 backdrop-blur px-4 py-3 text-sm text-white">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span>① GC Annex</span>
                    <span aria-hidden="true" class="text-white/50">&rarr;</span>
                    <span>② Gordon College Main Campus</span>
                    <span aria-hidden="true" class="text-white/50">&rarr;</span>
                    <span>③ Pag-asa Market</span>
                </div>
            </div>
        </div>

        <div class="mt-6 flex">
            <a href="{{ route('catalog.index') }}" class="inline-flex w-full min-h-[44px] items-center justify-center rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand lg:w-auto">Browse items near you</a>
        </div>
    </div>

    <script>
        (function () {
            var video = document.getElementById('built-around-route-video');
            if (!video) return;

            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            video.pause();

            if (reduce) {
                video.removeAttribute('autoplay');
                return;
            }

            if (!('IntersectionObserver' in window)) {
                video.play().catch(function () {});
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        video.play().catch(function () {});
                    } else {
                        video.pause();
                    }
                });
            }, { threshold: 0.25 });

            observer.observe(video);
        })();
    </script>
</section>
