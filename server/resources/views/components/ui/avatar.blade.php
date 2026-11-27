{{-- Profile picture with an initials fallback (App\Support\Avatar gives the URL).
     <x-ui.avatar :src="$url" :name="$name" class="h-6 w-6 text-[10px]" />
     If there is no picture, or the file is missing (onerror), the initials show instead. --}}
@props(['src' => null, 'name' => '', 'alt' => null])

@php($initials = \App\Support\Avatar::initials($name))

<span {{ $attributes->merge(['class' => 'relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-100 font-bold text-gray-500']) }}>
    <span aria-hidden="true">{{ $initials }}</span>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt ?? $name }}" loading="lazy" decoding="async"
             class="absolute inset-0 h-full w-full object-cover"
             onerror="this.remove()">
    @endif
</span>
