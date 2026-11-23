{{-- Filter select for seller toolbars. --}}
@props(['model', 'ariaLabel' => null])

@php
    $id = 'seller-filter-'.uniqid('', true);
@endphp

<div class="w-full shrink-0 md:w-56">
    @if ($ariaLabel)
        <x-ui.select id="{{ $id }}" x-model="{{ $model }}" size="compact" placeholder="All" aria-label="{{ $ariaLabel }}">{{ $slot }}</x-ui.select>
    @else
        <x-ui.select id="{{ $id }}" x-model="{{ $model }}" size="compact" placeholder="All">{{ $slot }}</x-ui.select>
    @endif
</div>
