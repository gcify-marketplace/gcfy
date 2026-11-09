{{-- Filter select for seller toolbars. --}}
@props(['model', 'ariaLabel' => null])

<select x-model="{{ $model }}" @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
    {{ $slot }}
</select>
