@props(['category', 'readTime' => '', 'title', 'excerpt' => '', 'slug' => '#'])

@php
    $tagClass = match ($category) {
        'Buying & Meetups' => 'bg-brand/10 text-brand',
        'Selling & Payouts' => 'bg-amber-50 text-amber-700',
        'Account & Security' => 'bg-purple-50 text-purple-700',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<article class="group flex h-full flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition-all duration-200 motion-reduce:transition-none hover:-translate-y-1 hover:shadow-md active:scale-95">
    <div class="flex items-center justify-between gap-3">
        <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider {{ $tagClass }}">
            {{ $category }}
        </span>
        <span class="text-xs font-medium text-gray-500">{{ $readTime }}</span>
    </div>
    <h3 class="mt-4 text-base font-bold text-gray-900">{{ $title }}</h3>
    <p class="mt-2 flex-1 text-sm leading-relaxed text-gray-600">{{ $excerpt }}</p>
    @if ($slug && $slug !== '#')
        <a href="{{ $slug }}" class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-brand hover:underline">
            Read Guide
            <svg class="h-4 w-4 transition-transform duration-200 motion-reduce:transform-none group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    @else
        {{-- TODO(backend): link to the real article route when article pages exist. --}}
        <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-brand/70">Read Guide</span>
    @endif
</article>
