@props(['label', 'value' => null, 'unit' => null, 'subtext' => null, 'tone' => 'default', 'valueTone' => null, 'bind' => null, 'icon' => null, 'trend' => null])

@php
    $tones = [
        'default' => ['card' => 'border-gray-200 bg-white', 'label' => 'text-gray-500', 'value' => 'text-gray-900', 'unit' => 'text-gray-500', 'subtext' => 'text-gray-500'],
        'brand' => ['card' => 'border-brand bg-brand', 'label' => 'text-white/80', 'value' => 'text-white', 'unit' => 'text-white/80', 'subtext' => 'text-white/80'],
        'warning' => ['card' => 'border-orange-200 bg-orange-50', 'label' => 'text-orange-700', 'value' => 'text-orange-700', 'unit' => 'text-orange-700', 'subtext' => 'text-orange-700'],
        'amber' => ['card' => 'border-amber-200 bg-amber-50', 'label' => 'text-amber-700', 'value' => 'text-amber-700', 'unit' => 'text-amber-700', 'subtext' => 'text-amber-700'],
        'green' => ['card' => 'border-green-200 bg-green-50', 'label' => 'text-green-700', 'value' => 'text-green-700', 'unit' => 'text-green-700', 'subtext' => 'text-green-700'],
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
    <div class="flex items-start justify-between">
        <p class="text-xs font-bold uppercase tracking-wider {{ $toneClass['label'] }}">{{ $label }}</p>
        @if ($icon)
            <div class="rounded-lg p-2 {{ $tone === 'brand' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
    <p class="mt-2 text-3xl font-black tracking-tight {{ $valueClass }}">
        @if ($bind)
            <span x-text="{{ $bind }}">{{ $value }}</span>
        @else
            {{ $value }}
        @endif
        @if ($unit)
            <span class="ml-1 text-base font-bold {{ $toneClass['unit'] }}">{{ $unit }}</span>
        @endif
    </p>
    <div class="mt-1 flex items-center gap-2">
        @if ($subtext)
            <p class="text-xs font-medium {{ $toneClass['subtext'] }} leading-tight">{{ $subtext }}</p>
        @endif
    </div>
</div>
