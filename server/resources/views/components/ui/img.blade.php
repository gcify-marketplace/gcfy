@props(['src' => '', 'alt' => ''])

<img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" onerror="this.onerror=null;this.src='/images/placeholder.svg'" {{ $attributes->merge(['class' => '']) }} />
