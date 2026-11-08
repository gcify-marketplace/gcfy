@php
    // Paths relative to public/. Falls back to mapElement.png until the re-export exists.
    $routeDiagram = file_exists(public_path('images/landingPage/campus-route-diagram.png'))
        ? 'images/landingPage/campus-route-diagram.png'
        : 'images/landingPage/mapElement.png';
    $hasDiagram = file_exists(public_path($routeDiagram));

    $satelliteMapFile = 'images/landingPage/vid&gift/olongapoGift.webp';   // animated WebP (filesystem path)
    $satelliteMap = 'images/landingPage/vid%26gift/olongapoGift.webp';     // URL-encoded path for asset()
    $hasSatellite = file_exists(public_path($satelliteMapFile));

    $eyebrow = 'WHERE GCFY OPERATES';
    $heading = 'Built around Gordon College.';
    $paragraph = 'GCfy is not a global store. It lives between the places students already go: the GC Annex, the Main Campus, and Pag Asa Market. Meetups happen where you already are.';
@endphp

{{-- Background gradient: exact stops from the Figma design (not brand tokens on purpose).
     If the team adds these colors to tailwind.config.js later, replace the hex values. --}}
<section class="relative overflow-hidden w-full bg-[linear-gradient(to_left,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] py-12 lg:py-20 overflow-x-hidden">
    <div class="w-full max-w-7xl mx-auto px-6 lg:px-10 box-border">
        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="flex flex-col lg:flex-row items-center gap-8 lg:gap-16 transition-all duration-700 ease-out">

            {{-- Left: text column --}}
            <div class="flex-1 max-w-md text-center lg:text-left">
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

            {{-- Right: expanding accordion cards.
                 group = when the container is hovered, children can react with group-hover: --}}
            <div class="group flex flex-col md:flex-row gap-3 w-full max-w-2xl lg:justify-self-end md:h-[450px]">

                {{-- 1. Route diagram: dark fill so object-contain bars blend in --}}
                <div class="relative h-60 md:h-auto overflow-hidden rounded-[20px] shadow-lg
                            md:flex-[1_1_0]
                            transition-[flex,opacity] duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] motion-reduce:transition-none
                            md:group-hover:flex-[0.6] md:group-hover:opacity-60
                            md:hover:!flex-[2] md:hover:!opacity-100
                            bg-gray-950">
                    @if ($hasDiagram)
                        <x-ui.img src="{{ asset($routeDiagram) }}"
                             alt="Route diagram showing GC Annex, Gordon College Main Campus and Pag Asa Market"
                             width="600" height="800"
                             class="absolute inset-0 h-full w-full object-cover object-center" />
                    @else
                        {{-- TODO(manual): image {{ $routeDiagram }} (route diagram, portrait 3:4) --}}
                        <div class="absolute inset-0 bg-gray-300"></div>
                    @endif
                </div>

                {{-- 2. Satellite GIF: rounded, soft shadow on the card --}}
                <div class="relative h-60 md:h-auto overflow-hidden rounded-[20px] shadow-lg
                            md:flex-[1_1_0]
                            transition-[flex,opacity] duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] motion-reduce:transition-none
                            md:group-hover:flex-[0.6] md:group-hover:opacity-60
                            md:hover:!flex-[2] md:hover:!opacity-100
                            bg-gray-800">
                    @if ($hasSatellite)
                        <x-ui.img src="{{ asset($satelliteMap) }}"
                             alt="Animated satellite map of the Gordon College area"
                             width="600" height="800"
                             loading="lazy" decoding="async"
                             class="absolute inset-0 h-full w-full object-cover" />
                    @else
                        {{-- TODO(manual): image {{ $satelliteMap }} (satellite photo, portrait 3:4) --}}
                        <div class="absolute inset-0 bg-gray-300"></div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>
