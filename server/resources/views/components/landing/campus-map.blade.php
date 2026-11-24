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
        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="flex flex-col items-start gap-8 transition-all duration-700 ease-out">

            {{-- Text --}}
            <div class="max-w-3xl text-left">
                <p class="text-xs uppercase tracking-[0.25em] text-white/60 mb-4"> {{-- TODO(manual): color --}}
                    {{ $eyebrow }}
                </p>
                <h2 class="mt-5 text-2xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                    {{ $heading }}
                </h2>
                <p class="mt-7 text-base lg:text-lg text-white/70 leading-relaxed"> {{-- TODO(manual): color --}}
                    {{ $paragraph }}
                </p>
            </div>
        </div>
    </div>

    <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 box-border mt-10 lg:mt-14">
        {{-- Beginner note: muted + playsinline allow autoplay; preload="none" and the observer stop playback/download until the map is on screen. --}}
        <div class="relative w-full aspect-[16/9] md:aspect-[21/9] rounded-2xl overflow-hidden shadow-xl bg-gray-950">
            <video
                id="built-around-route-video"
                class="absolute inset-0 h-full w-full object-cover"
                autoplay muted loop playsinline preload="none"
                poster="{{ $routePoster }}"
                aria-label="Animated route map from the GC Annex through the Main Campus to the market"
            >
                <source src="{{ $routeVideo }}" type="video/mp4">
            </video>
            {{-- Edge fade blends the media into the dark green section without hiding map labels. --}}
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0D1F1A]/50 via-transparent to-[#0D1F1A]/50" aria-hidden="true"></div>
        </div>

        <p class="mt-4 text-sm text-white/60">
            GC Annex &rarr; Gordon College Main Campus &rarr; Pag-asa Market
        </p>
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
