{{--
    Quantity stepper.
    Usage: <x-ui.quantity-stepper model="form.stock" :min="1" />
    The `model` prop is the Alpine expression to bind (for example: form.stock).
--}}
@props(['model' => 'qty', 'min' => 1, 'max' => null])

<div class="flex w-fit items-center overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">
    <button
        type="button"
        @click="{{ $model }} = Math.max({{ (int) $min }}, Number({{ $model }}) - 1)"
        aria-label="Decrease quantity"
        class="flex h-[44px] w-10 items-center justify-center border-r border-gray-300 bg-gray-50 text-gray-600 transition-colors hover:bg-gray-100"
    >
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
    </button>

    <input
        type="number"
        x-model.number="{{ $model }}"
        @change="{{ $model }} = Math.max({{ (int) $min }}, Number.isFinite(Number({{ $model }})) ? Number({{ $model }}) : {{ (int) $min }})"
        min="{{ (int) $min }}"
        @if ($max) max="{{ (int) $max }}" @endif
        inputmode="numeric"
        aria-label="Quantity"
        class="h-[44px] w-14 border-0 bg-transparent px-2 text-center text-sm font-semibold text-gray-900 focus:ring-0"
    >

    <button
        type="button"
        @click="{{ $max ? $model.' = Math.min('.(int) $max.', Number('.$model.') + 1)' : $model.' = Number('.$model.') + 1' }}"
        aria-label="Increase quantity"
        class="flex h-[44px] w-10 items-center justify-center border-l border-gray-300 bg-gray-50 text-gray-600 transition-colors hover:bg-gray-100"
    >
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </button>
</div>
