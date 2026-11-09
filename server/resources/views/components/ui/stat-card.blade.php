{{--
    Reusable Stat Card for Seller Dashboard.
    Static color map so Tailwind can see every class.
--}}
@props(['label', 'value', 'trend' => null, 'icon' => null, 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand/10 text-brand',
        'green' => 'bg-green-50 text-green-600',
        'blue' => 'bg-blue-50 text-blue-600',
        'yellow' => 'bg-yellow-50 text-yellow-600',
        'red' => 'bg-red-50 text-red-600',
    ];
    $toneClass = $tones[$tone] ?? $tones['brand'];
    $trendClass = str_starts_with(trim((string) $trend), '+')
        ? 'text-green-600'
        : (str_starts_with(trim((string) $trend), '-') ? 'text-red-600' : 'text-gray-500');
@endphp

<div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col gap-2">
    <div class="flex items-center justify-between gap-3">
        <span class="text-sm font-medium text-gray-500 whitespace-nowrap">{{ $label }}</span>
        @if($icon)
            <div class="shrink-0 p-2 rounded-xl {{ $toneClass }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
    <div class="flex items-baseline gap-2">
        <span class="text-2xl font-black text-gray-900">{{ $value }}</span>
        @if($trend)
            <span class="text-xs font-bold {{ $trendClass }}">{{ $trend }}</span>
        @endif
    </div>
</div>
