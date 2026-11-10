{{-- Star rating with an optional numeric value.
     Props: value (number), size (sm|md), showValue (bool). --}}
@props(['value' => 0, 'size' => 'sm', 'showValue' => false])

@php
    $filled = (int) round((float) $value);
    $starSize = $size === 'md' ? 'h-4 w-4' : 'h-3.5 w-3.5';
@endphp

<span class="inline-flex items-center gap-1" aria-label="Rated {{ $value }} out of 5">
    <span class="inline-flex items-center gap-0.5" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            <svg class="{{ $starSize }} {{ $i <= $filled ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
            </svg>
        @endfor
    </span>
    @if ($showValue)
        <span class="text-xs font-semibold text-gray-600">{{ number_format((float) $value, 1) }}</span>
    @endif
</span>
