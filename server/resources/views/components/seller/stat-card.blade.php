{{-- Seller KPI tile. tone: default | brand | warning | danger. bind: optional Alpine expression rendered with x-text instead of value. --}}
@props(['label', 'value' => null, 'unit' => null, 'subtext' => null, 'tone' => 'default', 'valueTone' => null, 'bind' => null])

@php
    $tones = [
        'default' => ['card' => 'border-gray-200 bg-white', 'label' => 'text-gray-500', 'value' => 'text-gray-900', 'unit' => 'text-gray-500', 'subtext' => 'text-gray-500'],
        'brand' => ['card' => 'border-brand bg-brand', 'label' => 'text-white/80', 'value' => 'text-white', 'unit' => 'text-white/80', 'subtext' => 'text-white/80'],
        'warning' => ['card' => 'border-orange-200 bg-orange-50', 'label' => 'text-orange-700', 'value' => 'text-orange-700', 'unit' => 'text-orange-700', 'subtext' => 'text-orange-700'],
        'danger' => ['card' => 'border-red-200 bg-red-50', 'label' => 'text-red-700', 'value' => 'text-red-700', 'unit' => 'text-red-700', 'subtext' => 'text-red-700'],
    ];
    $toneClass = $tones[$tone] ?? $tones['default'];
    $valueTones = [
        'danger' => 'text-red-600',
        'warning' => 'text-orange-600',
        'brand' => 'text-brand',
    ];
    $valueClass = $valueTone ? ($valueTones[$valueTone] ?? $toneClass['value']) : $toneClass['value'];
@endphp

<div class="rounded-2xl border p-5 shadow-sm {{ $toneClass['card'] }}">
    <p class="text-xs font-bold uppercase tracking-wider {{ $toneClass['label'] }}">{{ $label }}</p>
    <p class="mt-1 text-3xl font-black tracking-tight {{ $valueClass }}">
        @if ($bind)
            <span x-text="{{ $bind }}"></span>
        @else
            {{ $value }}
        @endif
        @if ($unit)
            <span class="ml-1 text-base font-bold {{ $toneClass['unit'] }}">{{ $unit }}</span>
        @endif
    </p>
    @if ($subtext)
        <p class="mt-1 text-xs font-medium {{ $toneClass['subtext'] }}">{{ $subtext }}</p>
    @endif
</div>
