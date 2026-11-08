{{--
    Reusable button.
    Usage:  <x-ui.button>Buy now</x-ui.button>
            <x-ui.button variant="outline" href="/products">Browse</x-ui.button>
    variant: primary (default) | outline
    If you give an href it becomes a link, otherwise a real <button>.
--}}
@props(['variant' => 'primary', 'href' => null])

@php
    $base = 'inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2';
    $styles = [
        'primary' => 'bg-brand text-white hover:opacity-90',
        'outline' => 'border border-brand text-brand hover:bg-brand hover:text-white',
    ];
    $classes = $base.' '.($styles[$variant] ?? $styles['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
