{{-- Filter select for seller toolbars. --}}
@props(['model', 'ariaLabel' => null])

@php
    $id = 'seller-filter-'.uniqid('', true);
@endphp

@if ($ariaLabel)
    <x-ui.select id="{{ $id }}" x-model="{{ $model }}" size="compact" placeholder="All" aria-label="{{ $ariaLabel }}">{{ $slot }}</x-ui.select>
@else
    <x-ui.select id="{{ $id }}" x-model="{{ $model }}" size="compact" placeholder="All">{{ $slot }}</x-ui.select>
@endif
