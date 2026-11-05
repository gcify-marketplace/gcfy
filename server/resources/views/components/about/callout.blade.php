{{-- Callout with check icon. Props: title. --}}
@props(['title' => null])

<div class="bg-brand-50 border border-brand-100 rounded-xl px-5 py-4 flex items-start gap-3">
    <span class="shrink-0 h-7 w-7 rounded-full bg-brand-100 text-brand flex items-center justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    </span>
    <div>
        @if($title)
            <p class="text-sm font-semibold text-gray-900">{{ $title }}</p>
        @endif
        <p class="text-sm text-gray-700 mt-1 font-medium">{{ $slot }}</p>
    </div>
</div>
