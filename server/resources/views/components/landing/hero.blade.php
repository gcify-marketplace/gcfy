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

<section class="relative isolate min-h-[36rem] lg:min-h-[48rem] flex items-end overflow-hidden">
    {{-- Background Media Layer --}}
    <div class="absolute inset-0 -z-10">
        @if($heroImage)
            <img src="{{ $heroImage }}" alt="" aria-hidden="true" class="w-full h-full object-cover">
            {{-- TODO(manual): replace with <video autoplay muted loop playsinline poster="..."> when the video exists --}}
        @else
            <div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-500">
                TODO(manual): Hero image missing
            </div>
        @endif
    </div>

    {{-- Dark Overlay --}}
    <div class="absolute inset-0 bg-black/50 -z-10"></div>

    {{-- Content --}}
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-16 pb-24 pt-28 lg:pt-32 {{-- TODO(manual): full-width per Figma; other sections keep max-w-7xl --}}">
        <div>
            {{-- Headline --}}
            <h1 class="block font-extrabold uppercase tracking-tighter leading-[0.9] text-[clamp(2.5rem,7vw,8.5rem)] text-white drop-shadow-lg {{-- TODO(manual): fluid size tuned to match the Figma headline width (about 49% of the page width); second allowed arbitrary value besides text-stroke --}}">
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
                   class="inline-flex items-center justify-center px-6 py-3 bg-brand hover:bg-brand/90 text-white text-base font-semibold rounded-md shadow-lg transition-colors text-center {{-- TODO(manual): size --}}">
                    {{ $primaryCta['label'] }}
                </a>

                {{-- Outline White Button --}}
                <a href="{{ $secondaryCta['href'] }}"
                   class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-white text-base font-semibold rounded-md hover:bg-white/10 transition-colors text-center {{-- TODO(manual): size --}}">
                    {{ $secondaryCta['label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
