@props([
    'eyebrow' => 'Gordon College Marketplace',
    'title' => 'Explore Campus Listings',
    'subtitle' => 'Textbooks, uniforms, tech essentials, and verified partner stores — all with safe campus meet-ups.',
    'contained' => false,
])

@php
    $bannerImage = 'images/productList/productListBanner.jpg';
    $hasBanner = file_exists(public_path($bannerImage));
@endphp

<section class="relative w-full overflow-hidden bg-brand {{ $contained ? 'rounded-3xl' : '' }}">
    @if ($hasBanner)
        <x-ui.img
            src="{{ asset($bannerImage) }}"
            alt=""
            aria-hidden="true"
            loading="eager"
            class="absolute inset-0 h-full w-full object-cover"
        />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-brand via-brand/90 to-brand/75"></div>
    @endif

    <div class="relative py-7 sm:py-9 {{ $contained ? 'px-6 sm:px-8' : 'mx-auto max-w-7xl px-4' }}">
        @if ($eyebrow)
            <p class="text-xs font-bold uppercase tracking-wider text-brand-light">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-white/85">{{ $subtitle }}</p>
        @endif
    </div>
</section>
