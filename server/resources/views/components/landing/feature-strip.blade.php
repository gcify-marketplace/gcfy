@php
    // Hardcoded placeholder data (Rule 4): 5 strip items; real labels are typed by hand.
    $items = [
        ['icon' => 'shield', 'label' => 'GC Domain Only'],
        ['icon' => 'pin', 'label' => 'Safe Campus Meetups'],
        ['icon' => 'headset', 'label' => 'Admin Support'],
        ['icon' => 'flag', 'label' => 'Starting Local'],
    ];
    // Tunable marquee speed: milliseconds for one full loop.
    $durationMs = 40000;
    // Placeholder aria-label; final copy from the team.
    $ariaLabel = '[Strip aria-label]';
@endphp

{{-- Decorative scrolling feature strip (marquee). No headings: rule 7. --}}
<section
    x-data="{ anim: null }"
    @mouseenter="if (anim) anim.pause()"
    @mouseleave="if (anim) anim.play()"
    @focusin="if (anim) anim.pause()"
    @focusout="if (anim) anim.play()"
    aria-label="{{ $ariaLabel }}"
    class="relative overflow-hidden bg-gradient-to-r from-green-950 to-green-800 py-8 lg:py-10" {{-- TODO(manual): color --}}
>
    {{-- Decorative thin line pairs near the top and bottom edges. --}}
    <div class="absolute inset-x-0 top-2 h-px bg-white/20" aria-hidden="true"></div> {{-- TODO(manual): color --}}
    <div class="absolute inset-x-0 top-4 h-px bg-white/20" aria-hidden="true"></div> {{-- TODO(manual): color --}}
    <div class="absolute inset-x-0 bottom-2 h-px bg-white/20" aria-hidden="true"></div> {{-- TODO(manual): color --}}
    <div class="absolute inset-x-0 bottom-4 h-px bg-white/20" aria-hidden="true"></div> {{-- TODO(manual): color --}}

    {{-- Moving track. It holds the item list twice (two halves); each half repeats the items twice
         so the half is wider than any screen. A -50% shift then loops with no seam. --}}
    <div
        class="flex w-max items-center"
        x-init="
            console.log('FS init', 'reducedMotion=', window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            // Respect the user's reduced-motion preference: leave the strip static.
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            // Web Animations API: slide the whole track left by half its width, forever.
            this.anim = $el.animate(
                [{ transform: 'translateX(0)' }, { transform: 'translateX(-50%)' }],
                { duration: {{ $durationMs }}, iterations: Infinity, easing: 'linear' }
            );
            console.log('FS anim started', this.anim);
        "
    >
        @for ($half = 0; $half < 2; $half++)
            {{-- The second half is a duplicate, so hide it from assistive tech. --}}
            <div class="flex items-center" @if ($half === 1) aria-hidden="true" @endif>
                @for ($repeat = 0; $repeat < 2; $repeat++)
                    {{-- Only the very first set of items is real content; later repeats are decorative. --}}
                    <div class="flex items-center" @if ($half > 0 || $repeat > 0) aria-hidden="true" @endif>
                        @foreach ($items as $item)
                            <div class="flex shrink-0 items-center gap-4 mr-16 lg:mr-24">
                                {{-- One switch picks the icon so each SVG is written once per type. --}}
                                @switch($item['icon'])
                                    @case('shield')
                                        <svg class="h-6 w-6 lg:h-7 lg:w-7 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"> {{-- TODO(manual): color --}}
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        @break
                                    @case('pin')
                                        <svg class="h-6 w-6 lg:h-7 lg:w-7 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"> {{-- TODO(manual): color --}}
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        @break
                                    @case('headset')
                                        <svg class="h-6 w-6 lg:h-7 lg:w-7 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"> {{-- TODO(manual): color --}}
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 1a9 9 0 00-9 9v5a3 3 0 003 3h1a1 1 0 001-1v-4a1 1 0 00-1-1H5a7 7 0 0114 0h-2a1 1 0 00-1 1v4a1 1 0 001 1h1a3 3 0 003-3v-5a9 9 0 00-9-9z" />
                                        </svg>
                                        @break
                                    @case('flag')
                                        <svg class="h-6 w-6 lg:h-7 lg:w-7 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"> {{-- TODO(manual): color --}}
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V4m0 0h12l-2 4 2 4H4" />
                                        </svg>
                                        @break
                                @endswitch
                                <span class="whitespace-nowrap text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight text-white/60"> {{-- TODO(manual): color --}}
                                    {{ $item['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        @endfor
    </div>
</section>
