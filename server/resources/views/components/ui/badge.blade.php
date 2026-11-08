{{--
    Reusable count badge (dot-sized).
    Usage: <x-ui.badge label="9+" /> inside a relative icon button.
    Hidden when empty by the caller via x-show / $show.
--}}
@props(['label'])

<span {{ $attributes->merge(['class' => 'pointer-events-none absolute right-1 top-1 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-none text-white ring-2 ring-brand']) }}>{{ $label }}</span>
