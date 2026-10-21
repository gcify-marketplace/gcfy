@php
    $heading = 'Sell everywhere people shop. Online and in person. Across campus and on social.';
    $linkLabel = 'Explore Now >';
    $linkHref = '#';
    $cards = [
        ['image' => asset('images/landingPage/gcSchool.jpg'), 'alt' => '[School building alt]'],
        ['image' => asset('images/landingPage/online-shopping-1.jpg'), 'alt' => '[Phone shopping alt]'],
        ['image' => asset('images/landingPage/image3.png'), 'alt' => '[Website screenshot alt]'],
    ];
@endphp

{{-- Relative z-index and negative margin to create the overlap with the hero section --}}
<section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative z-10 -mt-10 lg:-mt-16 rounded-t-[2.5rem] lg:rounded-t-[5rem] bg-neutral-950 pt-12 lg:pt-20 pb-8 lg:pb-12 overflow-x-hidden transition-all duration-700 ease-out">
    <div class="w-full max-w-7xl mx-auto px-6 lg:px-10 box-border">

        {{-- Header Row --}}
        <div x-data="reveal" data-reveal-delay="80" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'" class="flex flex-col md:flex-row md:items-start md:justify-between mb-8 lg:mb-12 gap-4 transition-all duration-700 ease-out">
            <h2 class="max-w-3xl text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight">
                {{ $heading }}
            </h2>
            <a href="{{ $linkHref }}" class="inline-flex items-center font-medium text-white hover:text-green-300 transition-colors no-underline whitespace-nowrap shrink-0 text-xl lg:text-2xl font-bold underline underline-offset-4">
                {{ $linkLabel }}
            </a>
        </div>

        {{-- Photo Cards Row --}}
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 w-full min-w-0">
            {{-- First card --}}
            <div x-data="reveal" data-reveal-delay="0" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative overflow-hidden rounded-2xl h-48 sm:h-56 lg:h-72 w-full min-w-0 col-span-1 sm:col-span-2 transition-all duration-700 ease-out hover:shadow-2xl">
                @if($cards[0]['image'])
                    <img src="{{ $cards[0]['image'] }}" alt="{{ $cards[0]['alt'] }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-500">{{-- TODO(manual): image --}}</div>
                @endif
            </div>

            {{-- Second card: narrow --}}
            <div x-data="reveal" data-reveal-delay="120" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative overflow-hidden rounded-2xl h-48 sm:h-56 lg:h-72 w-full min-w-0 col-span-1 sm:col-span-1 transition-all duration-700 ease-out hover:shadow-2xl">
                @if($cards[1]['image'])
                    <img src="{{ $cards[1]['image'] }}" alt="{{ $cards[1]['alt'] }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-500">{{-- TODO(manual): image --}}</div>
                @endif
            </div>

            {{-- Third card: wide --}}
            <div x-data="reveal" data-reveal-delay="240" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative overflow-hidden rounded-2xl h-48 sm:h-56 lg:h-72 w-full min-w-0 col-span-1 sm:col-span-2 transition-all duration-700 ease-out hover:shadow-2xl">
                @if($cards[2]['image'])
                    <img src="{{ $cards[2]['image'] }}" alt="{{ $cards[2]['alt'] }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-500">{{-- TODO(manual): image --}}</div>
                @endif
            </div>
        </div>
    </div>
</section>
