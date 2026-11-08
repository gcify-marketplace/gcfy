@props([
    'title',
    'message' => null,
    'icon' => 'inbox',
    'actionLabel' => null,
    'actionUrl' => null,
    'variant' => 'empty',
])

@php
    $isError = $variant === 'error';
    $borderClass = $isError ? 'border-red-200' : 'border-gray-200';
    $iconClass = $isError ? 'text-red-400' : 'text-brand/60';
    $titleClass = $isError ? 'text-red-700' : 'text-gray-900';
    $buttonClass = $isError ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-brand hover:bg-brand/90 text-white';
@endphp

<div class="flex flex-col items-center justify-center text-center px-6 py-12 rounded-2xl border {{ $borderClass }} bg-white">
    <div class="{{ $iconClass }} mb-4">
        @if ($icon === 'error')
            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
        @elseif ($icon === 'search')
            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        @else
            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h7M16 19h6m-3-3v6" />
            </svg>
        @endif
    </div>

    <h3 class="text-lg font-semibold {{ $titleClass }}">{{ $title }}</h3>

    @if ($message)
        <p class="mt-2 text-sm text-gray-500 max-w-md">{{ $message }}</p>
    @endif

    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="mt-6 inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold {{ $buttonClass }} transition-colors">
            {{ $actionLabel }}
        </a>
    @endif
</div>
