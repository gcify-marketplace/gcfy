{{-- Reusable star rating.
     Props: value (number), count (nullable), size (sm|md). --}}
@props(['value' => 0, 'count' => null, 'size' => 'sm'])

@php
    $filled = (int) round((float) $value);
    $starSize = $size === 'md' ? 'w-4 h-4' : 'w-3 h-3';
@endphp

<span class="inline-flex items-center gap-1" aria-label="Rated {{ $value }} out of 5">
    @for ($i = 1; $i <= 5; $i++)
        <svg class="{{ $starSize }} {{ $i <= $filled ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
        </svg>
    @endfor
    @if ($count !== null)
        <span class="text-xs text-gray-500">({{ $count }})</span>
    @endif
</span>