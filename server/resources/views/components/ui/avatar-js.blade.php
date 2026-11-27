{{-- Alpine version of <x-ui.avatar> for lists drawn in the browser (chat, reviews).
     <x-ui.avatar-js src="row.avatar" text="row.initials" class="h-11 w-11 text-xs" />
     src / text are Alpine expressions. The initials stay underneath; the photo covers them when it loads. --}}
@props(['src', 'text'])

<span {{ $attributes->merge(['class' => 'relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full font-bold']) }} aria-hidden="true">
    <span x-text="{{ $text }}"></span>
    <template x-if="{{ $src }}">
        <img :src="{{ $src }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
    </template>
</span>
