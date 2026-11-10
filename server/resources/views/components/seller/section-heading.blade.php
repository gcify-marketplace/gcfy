{{-- Consistent card/section heading for seller pages. h2 level; use inside page sections. --}}
@props(['title', 'description' => null, 'id' => null])

<div class="flex flex-wrap items-start justify-between gap-3">
    <div class="min-w-0">
        <h2 @if ($id) id="{{ $id }}" @endif class="text-base font-bold tracking-tight text-gray-900">{{ $title }}</h2>
        @if ($description)
            <p class="mt-0.5 text-sm leading-snug text-gray-500">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endif
</div>
