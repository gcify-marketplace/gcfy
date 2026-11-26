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

<div class="bg-white p-4 sm:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col gap-2 min-w-0">
    <div class="flex items-start justify-between gap-2">
        <span class="text-xs sm:text-sm font-medium text-gray-500 sm:whitespace-nowrap">{{ $label }}</span>
        @if($icon)
            <div class="shrink-0 p-1.5 sm:p-2 rounded-xl {{ $toneClass }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
    <div class="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:gap-2">
        <span class="text-xl sm:text-2xl font-black text-gray-900 break-words">{{ $value }}</span>
        @if($trend)
            <span class="text-[11px] sm:text-xs font-bold leading-tight {{ $trendClass }}">{{ $trend }}</span>
        @endif
    </div>
</div>
