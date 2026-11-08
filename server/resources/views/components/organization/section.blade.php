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
])

@php
    // Stable per-section id so the toggle can point at its panel.
    $panelId = 'organization-panel-'.substr(md5($title), 0, 8);
@endphp

<section aria-label="{{ $title }}" x-data="{ open: @js((bool) $open) }">
    {{-- Section banner: clicking it opens/closes the card grid --}}
    <button type="button"
            @click="open = !open"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
            :aria-expanded="open.toString()"
            aria-controls="{{ $panelId }}"
            class="block w-full overflow-hidden rounded-xl text-left shadow-[0_8px_5px_-5px_rgba(0,0,0,0.50)] transition duration-200 hover:brightness-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/25 {{ $banner }}">
        <span class="flex min-h-[104px] items-stretch sm:min-h-[112px]">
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

            {{-- Section artwork slot: place the themed background graphic here. --}}
            <span aria-hidden="true" class="block w-[36%] shrink-0 border-l border-white/25 bg-black/5 sm:w-[54%] lg:w-[56%]"></span>
        </span>
    </button>

    {{-- Organization cards (shown only while the section is open) --}}
    <div id="{{ $panelId }}"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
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
</section>
