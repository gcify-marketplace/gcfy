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
    // Full Tailwind classes for the chevron: 'text-[#...] ring-[#...]/60'.
    // Use a dark shade of the banner's own hue so the icon stays legible on white.
    'icon' => 'text-gray-900 ring-gray-900/40',
])

@php
    // Stable per-section id so the toggle can point at its panel.
    $panelId = 'organization-panel-'.substr(md5($title), 0, 8);
@endphp

<section @if ($anchor) id="{{ $anchor }}" @endif
         aria-label="{{ $title }}"
         x-data="{ open: @js((bool) $open) }"
         class="gc-accordion scroll-mt-24">
    {{-- Section banner: clicking it opens/closes the card grid --}}
    <button type="button"
            @click="open = !open"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
            :aria-expanded="open.toString()"
            aria-controls="{{ $panelId }}"
            class="relative block w-full overflow-hidden rounded-xl text-left shadow-[0_8px_5px_-5px_rgba(0,0,0,0.50)] transition duration-200 ease-out hover:-translate-y-0.5 hover:shadow-[0_12px_8px_-6px_rgba(0,0,0,0.45)] hover:brightness-105 active:scale-[0.99] active:brightness-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/25 {{ $banner }}">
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
            </span>

            {{-- Right-hand spacer over the watermark; chevron pinned to the far right edge.
                 White disc + chevron and outline tinted with the department's own hue. --}}
            <span aria-hidden="true" class="flex flex-1 items-center justify-end pr-3 sm:pr-5">
                <svg class="gc-chevron h-9 w-9 rounded-full bg-white p-1.5 ring-2 {{ $icon }} transition-transform duration-200 ease-out" :class="open && 'rotate-180'"
                     fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
        </span>
    </button>

    {{-- Organization cards. The panel animates its height via an animated grid row
         (0fr <-> 1fr) so the cards below move smoothly with no layout jump.
         inert + aria-hidden keep a collapsed panel out of the tab order and AT.
         Animation is disabled entirely under prefers-reduced-motion (see app.css). --}}
    <div id="{{ $panelId }}"
         class="gc-panel grid grid-rows-[0fr] transition-[grid-template-rows] duration-200 ease-out"
         :class="open ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
         :aria-hidden="(!open).toString()"
         :inert="!open"
         role="region"
         aria-label="{{ $title }} organizations">
        <div class="min-h-0 overflow-hidden">
            <div class="mt-6 grid gap-6 md:grid-cols-2 md:gap-7">
                @foreach ($organizations as $organization)
                    @php
                        $name = is_array($organization) ? $organization['name'] : $organization;
                        $logo = is_array($organization) ? ($organization['logo'] ?? null) : null;
                        $href = is_array($organization) ? ($organization['href'] ?? null) : null;
                    @endphp
                    <x-organization.card :name="$name" :logo="$logo" :accent="$accent" :link="$link" :href="$href" />
                @endforeach
            </div>
        </div>
    </div>
</section>
