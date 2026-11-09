@php
    $heroImage = asset('images/landingPage/landing_videoplaceholder.jpg');
$headline = [
    [['text' => 'YOUR', 'outline' => false], ['text' => 'CAMPUS,', 'outline' => true]],
    [['text' => 'YOUR', 'outline' => false], ['text' => 'MARKET,', 'outline' => false]],
    [['text' => 'YOUR', 'outline' => false], ['text' => 'WAY.', 'outline' => false]],
];
    $paragraphLines = [
        'Buy, sell, and discover products and services',
        'within the Gordon College Institutions. ',
        'Trusted. Convenient. Made for us.',
    ];
    $primaryCta = ['label' => 'Get Started', 'href' => '#'];
    $secondaryCta = ['label' => 'Why use GCMarketPlace?', 'href' => '#'];
@endphp

<section class="relative isolate min-h-[36rem] lg:min-h-[48rem] flex items-end overflow-hidden w-full max-w-full">
    {{-- Background Media Layer: fallback JPG under the video; poster under prefers-reduced-motion --}}
    <div class="absolute inset-0 -z-10 overflow-hidden">
        <img src="{{ $heroImage }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async" class="absolute inset-0 h-full w-full object-cover">
        <video autoplay muted loop playsinline preload="auto" poster="{{ asset('images/landingPage/enhanceBanner-poster.jpg') }}"
               class="absolute inset-0 h-full w-full object-cover motion-reduce:hidden"
               aria-hidden="true" tabindex="-1">
            <source src="{{ asset('images/landingPage/enhanceBanner.mp4') }}" type="video/mp4">
        </video>
        <img src="{{ asset('images/landingPage/enhanceBanner-poster.jpg') }}" alt="" aria-hidden="true"
             loading="lazy" decoding="async"
             class="absolute inset-0 hidden h-full w-full object-cover motion-reduce:block">
    </div>

    {{-- Dark Overlay: kept and slightly strengthened for the (brighter) CGI frames --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-black/40 -z-10"></div>

    {{-- Content --}}
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" class="w-full max-w-full px-6 pb-24 pt-28 lg:pt-32 transition-all duration-700 ease-out">
        <div>
            {{-- Headline --}}
            <h1 class="block font-extrabold uppercase tracking-tighter leading-[0.9] text-3xl sm:text-5xl md:text-6xl lg:text-7xl text-white drop-shadow-2xl">
                @foreach($headline as $line)
                    @php
                        // Skip a line that has no non-blank words.
                        $nonBlank = collect($line)->filter(fn ($w) => ! blank($w['text']))->values();
                    @endphp
                    @if($nonBlank->isEmpty())
                        @continue
                    @endif
                    <span class="block">
                        @foreach($line as $word)
                            @if(blank($word['text']))
                                @continue
                            @endif
                            <span class="inline-block {{ $word['outline'] ? 'text-transparent [-webkit-text-stroke:2px_white]' : '' }}">{{ $word['text'] }}</span>{{ $loop->last ? '' : ' ' }}
                        @endforeach
                    </span>
                @endforeach
            </h1>

            {{-- Paragraph --}}
            <p class="mt-6 text-lg sm:text-xl lg:text-2xl text-white/90 leading-relaxed max-w-2xl {{-- TODO(manual): size --}}">
                @foreach($paragraphLines as $line)
                    {{ $line }}<br>
                @endforeach
            </p>

            {{-- Buttons --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                {{-- Solid Green Button --}}
                <a href="{{ $primaryCta['href'] }}"
                   class="inline-flex items-center justify-center px-8 py-4 bg-green-600 hover:bg-green-500 text-white text-base font-semibold rounded-lg shadow-lg transition-colors text-center {{-- TODO(manual): size --}}">
                    {{ $primaryCta['label'] }}
                </a>

                {{-- Outline White Button --}}
                <a href="{{ $secondaryCta['href'] }}"
                   class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-white text-base font-semibold rounded-lg hover:bg-white/10 transition-colors text-center {{-- TODO(manual): size --}}">
                    {{ $secondaryCta['label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
