@props(['items' => [], 'ariaLabel' => 'Platform highlights', 'durationMs' => 45000])

{{-- Interactive scrolling feature strip (marquee). Pauses on hover/focus. --}}
@if (! empty($items))
<section
    aria-label="{{ $ariaLabel }}"
    class="group relative overflow-hidden border-y border-white/10 bg-gradient-to-r from-neutral-950 to-brand/10 py-4 backdrop-blur-sm sm:py-5 motion-reduce:transition-none"
>
    {{-- Top edge gradient line --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-brand-light/30 to-transparent" aria-hidden="true"></div>
    {{-- Faint mint glow behind center --}}
    <div class="pointer-events-none absolute left-1/2 top-1/2 h-24 w-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-light/5 blur-3xl" aria-hidden="true"></div>

    <div
        class="flex w-max items-center gap-6 animate-marquee motion-reduce:animate-none group-hover:[animation-play-state:paused] group-focus-within:[animation-play-state:paused] edge-fade motion-reduce:flex-wrap motion-reduce:justify-center motion-reduce:w-full motion-reduce:gap-6"
        style="animation-duration: {{ $durationMs }}ms; will-change: transform;"
    >
        @for ($copy = 0; $copy < 4; $copy++)
            <div class="flex items-center gap-6" @if ($copy > 0) aria-hidden="true" @endif>
                @foreach ($items as $item)
                    @php
                        $href = auth()->guest() && ! empty($item['guest_href'])
                            ? $item['guest_href']
                            : ($item['href'] ?? '#');
                    @endphp
                    <a
                        href="{{ $href }}"
                        @if ($copy > 0) tabindex="-1" @endif
                        class="flex shrink-0 cursor-pointer items-center gap-3 rounded-full border border-white/[0.07] bg-white/[0.04] px-5 py-2.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition hover:border-brand-light/40 hover:bg-white/[0.1] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2 focus-visible:ring-offset-neutral-950"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand/20 text-brand-light shadow-[0_0_8px_rgba(160,255,172,0.15)] sm:h-8 sm:w-8">
                            @switch($item['icon'])
                                @case('headset')
                                    <svg class="h-[18px] w-[18px] sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 1a9 9 0 00-9 9v5a3 3 0 003 3h1a1 1 0 001-1v-4a1 1 0 00-1-1H5a7 7 0 0114 0h-2a1 1 0 00-1 1v4a1 1 0 001 1h1a3 3 0 003-3v-5a9 9 0 00-9-9z" />
                                    </svg>
                                    @break
                                @case('flag')
                                    <svg class="h-[18px] w-[18px] sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V4m0 0h12l-2 4 2 4H4" />
                                    </svg>
                                    @break
                                @case('shield-check')
                                    <svg class="h-[18px] w-[18px] sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    @break
                                @case('handshake')
                                    <svg class="h-[18px] w-[18px] sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                                    </svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="whitespace-nowrap text-sm font-medium tracking-wide text-white/85 sm:text-base">
                            {{ $item['label'] }}
                        </span>
                    </a>
                    <span class="h-1 w-1 shrink-0 rounded-full bg-brand-light/40" aria-hidden="true"></span>
                @endforeach
            </div>
        @endfor
    </div>
</section>
@endif
