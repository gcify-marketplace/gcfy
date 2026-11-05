{{-- Text section for legal pages. Props: heading. --}}
@props(['heading' => null])

<section class="mb-6">
    @if($heading)
        <h3 class="text-sm font-semibold text-gray-900 mb-2">{{ $heading }}</h3>
    @endif
    <div class="text-sm leading-relaxed text-gray-700 font-medium">
        {{ $slot }}
    </div>
</section>
