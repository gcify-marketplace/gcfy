{{-- Hero image for About pages.
     Props: src (path under public/), caption (optional). --}}
@props(['src' => 'images/about/about-hero.jpg', 'caption' => null])

@php
    $fullPath = public_path($src);
    $exists = file_exists($fullPath);
@endphp

<div class="rounded-2xl overflow-hidden shadow-lg">
    @if($exists)
        <div class="relative h-56 sm:h-72 lg:h-80">
            <img src="{{ asset($src) }}" alt="{{ $caption ?? 'About GCfy' }}" class="w-full h-full object-cover">
            @if($caption)
                <span class="absolute bottom-4 left-4 bg-black/60 text-white text-xs font-medium rounded-md px-3 py-1.5 backdrop-blur-sm">
                    {{ $caption }}
                </span>
            @endif
        </div>
    @else
        <div class="relative h-56 sm:h-72 lg:h-80 bg-brand-50 border border-brand-100 flex items-center justify-center">
            @if($caption)
                <span class="bg-black/60 text-white text-xs font-medium rounded-md px-3 py-1.5 backdrop-blur-sm">
                    {{ $caption }}
                </span>
            @endif
        </div>
    @endif
</div>
{{-- TODO: drop campus photos into public/images/about/: about-hero.jpg, integrity-hero.jpg, blog-hero.jpg --}}
