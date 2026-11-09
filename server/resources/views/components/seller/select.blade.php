{{-- Filter select for seller toolbars. --}}
@props(['model', 'ariaLabel' => null])

<select x-model="{{ $model }}" @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif class="h-11 rounded-xl border border-gray-200 bg-white py-0 pl-4 pr-9 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
    {{ $slot }}
</select>
