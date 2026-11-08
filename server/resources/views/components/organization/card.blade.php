{{--
    One organization card.
    Usage: <x-organization.card name="Organization name" accent="border-[#FF62A1]/40" link="text-[#C2186B]" />

    Pass a public-relative image path as $logo to show the organization's logo, e.g.
        logo="images/organization/CCS/ccssc_logo.jpg"
    Without it, the full-height left panel stays empty for you to fill later.

    "View Products and Services" renders as a button until you pass an href,
    so no dead placeholder links are generated.
--}}
@props([
    'name',
    'logo' => null,
    'description' => 'Short description of the organization, its programs, and the advocacies it supports.',
    'accent' => 'border-brand/30',
    'link' => 'text-gray-600 hover:text-gray-900',
    'href' => null,
])

<article class="flex overflow-hidden rounded-xl bg-white shadow-[0_5px_4px_-3px_rgba(0,0,0,0.35)] transition duration-200 hover:-translate-y-1 hover:shadow-[0_9px_6px_-4px_rgba(0,0,0,0.42)]">
    {{-- Organization logo panel (full-height left side) --}}
    <div class="w-32 shrink-0 self-stretch overflow-hidden border-r-2 sm:w-36 {{ $logo ? 'bg-white' : 'bg-[#F1F0E9]' }} {{ $accent }}">
        @if ($logo)
            <img src="{{ asset($logo) }}" alt="{{ $name }} logo" width="144" height="144" loading="lazy" decoding="async" class="h-full w-full object-contain">
        @endif
    </div>

    <div class="min-w-0 flex-1 p-4">
        <h3 class="text-[13px] font-bold leading-snug text-gray-900">{{ $name }}</h3>

        <p class="mt-1 text-[11px] leading-relaxed text-gray-500">{{ $description }}</p>

        @if ($href)
            <a href="{{ $href }}"
               class="mt-2 inline-block text-[11px] font-medium underline underline-offset-2 {{ $link }}">
                View Products and Services
            </a>
        @else
            <button type="button"
                    class="mt-2 inline-block text-left text-[11px] font-medium underline underline-offset-2 {{ $link }}">
                View Products and Services
            </button>
        @endif
    </div>
</article>
