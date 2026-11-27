@php
    $routeVideo = asset('videos/built_Around.mp4');
    $routePoster = asset('videos/built_Around_poster.webp');

    $eyebrow = 'WHERE GCFY OPERATES';
    $heading = 'Built around Gordon College.';
    $headingTail = 'Gordon College.';
    $headingLead = \Illuminate\Support\Str::before($heading, $headingTail);
@endphp

{{-- Background gradient: exact stops from the Figma design (not brand tokens on purpose).
     If the team adds these colors to tailwind.config.js later, replace the hex values. --}}
<section id="campus-map" class="scroll-mt-20 relative overflow-hidden w-full bg-[linear-gradient(to_left,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] pt-8 pb-12 lg:pt-10 lg:pb-14 overflow-x-hidden">
    <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 box-border">
        <div class="lg:grid lg:grid-cols-[1.1fr_0.9fr] lg:items-end lg:gap-8">
            <div class="text-left">
                <p x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="flex items-center text-xs uppercase tracking-[0.25em] text-amber-300 mb-4 transition duration-700 ease-out delay-100 motion-reduce:transition-none">
                    <span class="mr-3 inline-block h-px w-8 bg-amber-300/70" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
                <h2 x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="mt-5 text-2xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight transition duration-700 ease-out delay-100 motion-reduce:transition-none">
                    {{ $headingLead }}<span class="bg-gradient-to-r from-white via-amber-200 to-amber-400 bg-clip-text text-transparent">{{ $headingTail }}</span>
                </h2>
            </div>
            <p x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="mt-7 lg:mt-0 max-w-xl text-base lg:text-lg text-white/75 leading-relaxed transition duration-700 ease-out delay-200 motion-reduce:transition-none">
                GCfy is not a global store. It lives between the places students already go: the <span class="font-medium text-amber-200">GC Annex</span>, the <span class="font-medium text-amber-200">Main Campus</span>, and <span class="font-medium text-amber-200">Pag-asa Market</span>. Meetups happen where you already are.
            </p>
        </div>
    </div>

    <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 box-border mt-8 lg:mt-10">
        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="relative transition duration-700 ease-out delay-200 motion-reduce:transition-none">
            <div class="pointer-events-none absolute -inset-x-4 -bottom-4 top-4 -z-10 rounded-2xl bg-brand/30 blur-3xl" aria-hidden="true"></div>
            {{-- Beginner note: muted + playsinline allow autoplay; preload="none" and the observer stop playback/download until the map is on screen. --}}
            <div class="relative w-full aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9] overflow-hidden rounded-2xl ring-1 ring-white/10 shadow-2xl shadow-black/40 bg-gray-950">
                <video
                    id="built-around-route-video"
                    class="absolute inset-0 h-full w-full object-cover object-[45%_60%] transition duration-700 lg:hover:scale-[1.02] motion-reduce:transition-none motion-reduce:hover:scale-100"
                    autoplay muted loop playsinline preload="none"
                    poster="{{ $routePoster }}"
                    aria-label="Animated route map from the GC Annex through the Main Campus to the market"
                >
                    <source src="{{ $routeVideo }}" type="video/mp4">
                </video>
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/60 via-black/20 to-transparent" aria-hidden="true"></div>
                <span class="absolute right-3 left-auto top-3 flex items-center rounded-full border border-amber-300/30 bg-black/40 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur sm:left-4 sm:right-auto sm:top-4">
                    <span class="mr-2 inline-block h-1.5 w-1.5 animate-pulse rounded-full bg-amber-400 motion-reduce:animate-none" aria-hidden="true"></span>
                    Meetup route
                </span>
                <div class="absolute inset-x-0 bottom-0 bg-black/40 px-4 py-2 text-xs text-white backdrop-blur sm:py-3 sm:text-sm">
                    <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap">
                        <span class="inline-flex shrink-0 items-center gap-1.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-300 text-xs font-bold text-black">1</span><span class="text-white">GC Annex</span></span>
                        <span aria-hidden="true" class="shrink-0 text-amber-300/70">&rarr;</span>
                        <span class="inline-flex shrink-0 items-center gap-1.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-300 text-xs font-bold text-black">2</span><span class="text-white">Gordon College Main Campus</span></span>
                        <span aria-hidden="true" class="shrink-0 text-amber-300/70">&rarr;</span>
                        <span class="inline-flex shrink-0 items-center gap-1.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-300 text-xs font-bold text-black">3</span><span class="text-white">Pag-asa Market</span></span>
                    </div>
                </div>
            </div>
        </div>

        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="mt-6 flex transition duration-700 ease-out delay-300 motion-reduce:transition-none">
            <a href="{{ route('catalog.index') }}" class="group inline-flex w-full min-h-[44px] items-center justify-center rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/30 transition duration-200 hover:-translate-y-0.5 hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand motion-reduce:transition-none motion-reduce:hover:translate-y-0 lg:w-auto">
                Browse items near you
                <svg class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1 motion-reduce:transition-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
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
