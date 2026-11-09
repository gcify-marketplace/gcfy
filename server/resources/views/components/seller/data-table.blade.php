{{-- Seller data table shell. Put thead/tbody markup in the slot. --}}
@props(['width' => 'md'])

@php
    $widths = [
        'md' => 'min-w-[720px]',
        'lg' => 'min-w-[880px]',
    ];
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm {{ $widths[$width] ?? $widths['md'] }}">
            {{ $slot }}
        </table>
    </div>
    @if (isset($footer))
        <div class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 sm:flex-row">
            {{ $footer }}
        </div>
    @endif
</div>
