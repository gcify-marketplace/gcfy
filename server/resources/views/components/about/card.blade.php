{{-- Card for community/article pages. Props: title. --}}
@props(['title' => null])

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition">
    @if($title)
        <h3 class="text-sm font-semibold text-brand">{{ $title }}</h3>
    @endif
    <div class="mt-2 text-sm leading-relaxed text-gray-700 font-medium">
        {{ $slot }}
    </div>
</div>
