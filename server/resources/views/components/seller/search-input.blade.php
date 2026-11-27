{{-- Search field for seller toolbars. --}}
@props(['model', 'placeholder' => 'Search...', 'ariaLabel' => null])

<div class="relative flex-1">
    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    </span>
    <input type="search" maxlength="50" x-model="{{ $model }}" placeholder="{{ $placeholder }}" aria-label="{{ $ariaLabel ?? $placeholder }}" class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none transition focus:border-brand focus:bg-white focus:ring-brand">
</div>
