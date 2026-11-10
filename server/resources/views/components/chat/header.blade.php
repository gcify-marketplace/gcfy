{{-- Shared chat window header. Slots: back, avatar (defaults to the initials prop), title (defaults to name/subtitle props), actions. --}}
@props(['name' => null, 'subtitle' => null, 'initials' => null])

<div class="flex h-12 shrink-0 items-center gap-2 border-b border-gray-100 px-2 sm:px-3 bg-white">
    @if (isset($back))
        <span class="shrink-0">{{ $back }}</span>
    @endif
    @if (isset($avatar))
        {{ $avatar }}
    @else
        <span class="h-8 w-8 shrink-0 rounded-full bg-brand/10 text-brand flex items-center justify-center text-[11px] font-bold" aria-hidden="true">{{ $initials }}</span>
    @endif
    @if (isset($title))
        {{ $title }}
    @else
        <span class="min-w-0 flex-1">
            <span class="block truncate text-xs font-semibold text-gray-900">{{ $name }}</span>
            @if ($subtitle)
                <span class="block truncate text-[9px] text-gray-400">{{ $subtitle }}</span>
            @endif
        </span>
    @endif
    @if (isset($actions))
        <span class="flex items-center gap-1">{{ $actions }}</span>
    @endif
</div>
