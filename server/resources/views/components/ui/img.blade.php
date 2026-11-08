@props(['src' => '', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'fetchpriority' => null])

<img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $loading }}" decoding="{{ $decoding }}"
     @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
     onerror="this.onerror=null;this.src='/images/placeholder.svg'" {{ $attributes->merge(['class' => '']) }} />
