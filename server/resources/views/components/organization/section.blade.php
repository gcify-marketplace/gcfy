{{--
    One college/category section: a colored banner that acts as a dropdown toggle,
    followed by a collapsible 2-column card grid.

    Usage:
        <x-organization.section
            title="COLLEGE OF COMPUTER STUDIES"
            banner="bg-gradient-to-r from-[#FF6A2B] to-[#E03A00]"
            accent="border-[#FF4501]/40"
            link="text-[#C23300] hover:text-[#8A2400]"
            :organizations="['Org A', 'Org B']" />

    The section starts collapsed. Pass :open="true" to show one expanded by default.

    Each organization may also carry 'href' => '...'; the card then renders its
    "View Products and Services" link instead of a button.

    Optional watermark: pass a department emblem SVG, e.g.
        :watermark="'images/organization/CCSDEPT.svg'"
    It is scaled up, grayscale-tinted with multiply, and clipped along a circular
    arc so only a macro section shows behind the content.

    $banner, $accent and $link are complete Tailwind class strings supplied from
    organization/index.blade.php so the Tailwind build can find every class.
    $banner can be a gradient (bg-gradient-to-r from-... to-...) or a solid bg-[#...].
--}}
@props([
    'title',
    'banner',
    'accent',
    'link',
    'organizations' => [],
    'open' => false,
    'watermark' => null,
    'anchor' => null,
])

@php
    // Stable per-section id so the toggle can point at its panel.
    $panelId = 'organization-panel-'.substr(md5($title), 0, 8);
@endphp

<section @if ($anchor) id="{{ $anchor }}" @endif
         aria-label="{{ $title }}"
         x-data="{ open: @js((bool) $open) }"
         class="scroll-mt-24">
    {{-- Section banner: clicking it opens/closes the card grid --}}
    <button type="button"
            @click="open = !open"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
            :aria-expanded="open.toString()"
            aria-controls="{{ $panelId }}"
            class="relative block w-full overflow-hidden rounded-xl text-left shadow-[0_8px_5px_-5px_rgba(0,0,0,0.50)] transition duration-200 hover:brightness-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/25 {{ $banner }}">
        {{-- Watermark panel: its left edge is a circular arc, flush to the right edge.
             rx = 58px and ry = half the banner height, so the curve stays round at
             every breakpoint and grows with the banner when titles wrap. --}}
        <span aria-hidden="true"
              style="border-top-left-radius: 58px 50%; border-bottom-left-radius: 58px 50%"
              class="pointer-events-none absolute inset-y-0 right-0 w-[36.75%] overflow-hidden sm:w-[52.75%] lg:w-[54.75%]">
            @if ($watermark)
                {{-- Grayscale + multiply turns the emblem into a monochrome shade of the banner color.
                     The 700% height crops to the emblem's centre, so the seal's own disc/background
                     never appears - only its artwork reads through as texture. --}}
                <img src="{{ asset($watermark) }}" alt="" aria-hidden="true"
                     width="400" height="400" loading="lazy" decoding="async"
                     class="absolute left-1/2 top-1/2 h-[700%] w-auto max-w-none -translate-x-1/2 -translate-y-1/2 opacity-55 mix-blend-multiply grayscale contrast-150">
            @endif
        </span>

        {{-- Divider: a 20px border following the same circular arc as the watermark
             edge, so the two stay flush and the curve reads as a circle, not an ellipse. --}}
        <span aria-hidden="true"
              style="border-top-left-radius: 58px 50%; border-bottom-left-radius: 58px 50%"
              class="pointer-events-none absolute inset-y-0 left-[63.25%] w-[58px] border-l-[20px] border-white/25 sm:left-[47.25%] lg:left-[45.25%]"></span>

        <span class="relative z-10 flex min-h-[104px] items-stretch sm:min-h-[112px]">
            <span class="flex w-[64%] items-center gap-3 px-5 py-4 sm:w-[46%] sm:px-7 lg:w-[44%]">
                <span class="text-balance text-[15px] font-extrabold uppercase leading-tight tracking-wide text-white sm:text-lg">
                    {{ $title }}
                </span>

                {{-- Dropdown chevron, kept beside the title so the artwork slot stays free. --}}
                <svg class="ml-auto h-5 w-5 shrink-0 text-white/90 transition-transform duration-300 sm:h-6 sm:w-6" :class="open && 'rotate-180'"
                     fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </span>

            {{-- Right-hand breathing room under the watermark. --}}
            <span aria-hidden="true" class="w-[34%] sm:w-[50%] lg:w-[52%]"></span>
        </span>
    </button>

    {{-- Organization cards (rendered only once a section is first opened, so
         collapsed sections don't fetch their logo images) --}}
    <template x-if="open">
        <div id="{{ $panelId }}"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="mt-6 grid gap-6 md:grid-cols-2 md:gap-7">
            @foreach ($organizations as $organization)
                @php
                    $name = is_array($organization) ? $organization['name'] : $organization;
                    $logo = is_array($organization) ? ($organization['logo'] ?? null) : null;
                    $href = is_array($organization) ? ($organization['href'] ?? null) : null;
                @endphp
                <x-organization.card :name="$name" :logo="$logo" :accent="$accent" :link="$link" :href="$href" />
            @endforeach
        </div>
    </template>
</section>
