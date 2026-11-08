{{--
    One college/category section: a colored banner followed by a 2-column card grid.

    Usage:
        <x-organization.section
            title="COLLEGE OF COMPUTER STUDIES"
            banner="bg-gradient-to-r from-[#FF6A2B] to-[#E03A00]"
            accent="border-[#FF4501]/40"
            link="text-[#C23300] hover:text-[#8A2400]"
            :organizations="['Org A', 'Org B']" />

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
])

<section aria-label="{{ $title }}">
    {{-- Section banner --}}
    <div class="overflow-hidden rounded-xl shadow-[0_8px_5px_-5px_rgba(0,0,0,0.50)] {{ $banner }}">
        <div class="flex min-h-[104px] items-stretch sm:min-h-[112px]">
            <div class="flex w-[64%] items-center px-5 py-4 sm:w-[46%] sm:px-7 lg:w-[44%]">
                <h2 class="text-balance text-[15px] font-extrabold uppercase leading-tight tracking-wide text-white sm:text-lg">
                    {{ $title }}
                </h2>
            </div>

            {{-- Section artwork slot: place the themed background graphic here. --}}
            <div aria-hidden="true" class="w-[36%] shrink-0 border-l border-white/25 bg-black/5 sm:w-[54%] lg:w-[56%]"></div>
        </div>
    </div>

    {{-- Organization cards --}}
    <div class="mt-6 grid gap-6 md:grid-cols-2 md:gap-7">
        @foreach ($organizations as $organization)
            @php
                $name = is_array($organization) ? $organization['name'] : $organization;
                $logo = is_array($organization) ? ($organization['logo'] ?? null) : null;
            @endphp
            <x-organization.card :name="$name" :logo="$logo" :accent="$accent" :link="$link" />
        @endforeach
    </div>
</section>
