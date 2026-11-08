@props(['href' => '#', 'variant' => 'primary'])

@php
    $classes = $variant === 'primary'
        ? 'inline-flex items-center justify-center px-4 py-2 rounded-md bg-brand text-white text-sm font-medium hover:bg-brand/90'
        : 'inline-flex items-center justify-center px-4 py-2 rounded-md border border-brand text-brand text-sm font-medium hover:bg-brand/5';
@endphp

@guest
    <a href="{{ route('login') }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@endguest

@auth
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@endauth
