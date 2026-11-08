{{--
    Reusable UI Card.
    Usage: <x-ui.card> Content </x-ui.card>
    Design: rounded-3xl, shadow-sm, border-gray-200, bg-white
--}}
<div {{ $attributes->merge(['class' => 'bg-white rounded-3xl shadow-sm border border-gray-200']) }}>
    {{ $slot }}
</div>
