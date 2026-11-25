@php
    $heroImage = asset('images/landingPage/landing_videoplaceholder.jpg');
    $heroVideo = asset('videos/hero.mp4');
    $heroPoster = asset('images/hero-poster.jpg');
    $paragraphLines = [
        'Buy, sell, and discover products and services',
        'within the Gordon College Institutions. ',
        'Trusted. Convenient. Made for us.',
    ];
    $primaryCta = ['label' => 'Get Started', 'href' => '#'];
    $secondaryCta = ['label' => 'Why use GCMarketPlace?', 'href' => '#'];
@endphp

<section class="relative isolate min-h-[60svh] sm:min-h-[68svh] lg:min-h-[48rem] flex items-center overflow-hidden w-full max-w-full">
    {{-- Background Media Layer: sharp fallback JPG under the video; poster under prefers-reduced-motion --}}
    <div class="absolute inset-0 -z-10 overflow-hidden">
        <img src="{{ $heroImage }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async" class="absolute inset-0 h-full w-full object-cover">
        <video
            x-data="{ reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches }"
            x-init="reduced ? $el.pause() : $el.play().catch(() => {})"
            :autoplay="!reduced"
            muted loop playsinline preload="metadata"
            poster="{{ $heroPoster }}"
            class="absolute inset-0 h-full w-full object-cover motion-reduce:hidden"
            aria-hidden="true" tabindex="-1"
        >
            <source src="{{ $heroVideo }}" type="video/mp4">
        </video>
        <img src="{{ $heroPoster }}" alt="" aria-hidden="true"
             loading="lazy" decoding="async"
             class="absolute inset-0 hidden h-full w-full object-cover motion-reduce:block">
    </div>

    {{-- Overlay: light left-to-right scrim keeps the text readable and the footage visible --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/70 via-black/35 to-black/10 sm:bg-gradient-to-r sm:from-black/60 sm:via-black/30 sm:to-transparent"></div>

    {{-- Content --}}
    <div class="mx-auto w-full px-4 py-8 sm:px-6 sm:py-24 lg:px-10 lg:py-28 xl:px-16">
        <div class="max-w-2xl">
            {{-- Headline --}}
            <h1 aria-label="Your campus, your market, your way." class="block font-extrabold uppercase tracking-tighter leading-[0.9] text-3xl sm:text-5xl md:text-6xl lg:text-7xl text-white drop-shadow-2xl">
                <span class="block">
                    YOUR
                    <span
                        x-data="typewriter(['CAMPUS', 'COMMUNITY', 'COLLEGE'])"
                        class="inline-block text-transparent [-webkit-text-stroke:2px_white]"
                        aria-hidden="true"
                    >
                        <span class="inline-grid">
                            {{-- Reserve the longest word so the line does not reflow while typing --}}
                            <span class="invisible col-start-1 row-start-1">COMMUNITY,</span>
                            <span class="col-start-1 row-start-1 whitespace-nowrap"><span x-text="text"></span>,<span class="inline-block w-0"><span class="ml-1 inline-block h-[0.8em] w-[2px] translate-y-[0.1em] bg-white animate-pulse motion-reduce:animate-none"></span></span></span>
                        </span>
                    </span>
                </span>
                <span class="block">YOUR MARKET,</span>
                <span class="block">YOUR WAY.</span>
            </h1>

            {{-- Paragraph --}}
            <p class="mt-3 sm:mt-6 text-sm sm:text-xl lg:text-2xl text-white/90 leading-relaxed max-w-2xl">
                @foreach($paragraphLines as $line)
                    {{ $line }}<br>
                @endforeach
            </p>

            {{-- Buttons --}}
            <div class="mt-6 flex flex-col sm:flex-row gap-2.5 sm:gap-4">
                {{-- Solid Green Button --}}
                <a href="{{ $primaryCta['href'] }}"
                   class="inline-flex min-h-[44px] w-full sm:w-auto items-center justify-center px-5 sm:px-7 py-2.5 sm:py-3 bg-brand hover:bg-brand/90 text-white text-sm sm:text-base font-semibold rounded-lg sm:rounded-xl shadow-lg transition-colors text-center">
                    {{ $primaryCta['label'] }}
                </a>

                {{-- Outline White Button --}}
                <a href="{{ $secondaryCta['href'] }}"
                   class="inline-flex min-h-[44px] w-full sm:w-auto items-center justify-center px-5 sm:px-7 py-2.5 sm:py-3 border-2 border-white text-white text-sm sm:text-base font-semibold rounded-lg sm:rounded-xl hover:bg-white/10 transition-colors text-center">
                    {{ $secondaryCta['label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
