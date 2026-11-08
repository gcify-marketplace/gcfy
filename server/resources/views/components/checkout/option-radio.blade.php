{{--
    Checkout Option Radio
    Usage: <x-checkout.option-radio name="payment" value="gcash" label="GCash" hint="Instructions after order" />
--}}
@props(['name', 'value', 'label', 'checked' => false, 'disabled' => false, 'hint' => null])

<label class="relative flex items-center gap-3 p-4 rounded-xl border-2 transition-all duration-200 cursor-pointer group
    has-[:checked]:border-brand has-[:checked]:bg-brand/5 border-gray-200 bg-white hover:border-gray-300">

    {{-- Hidden radio input for form submission --}}
    <input type="radio"
           name="{{ $name }}"
           value="{{ $value }}"
           {{ $checked ? 'checked' : '' }}
           {{ $disabled ? 'disabled' : '' }}
           class="sr-only peer">

    <div class="flex items-center justify-between w-full gap-4">
        <div class="flex items-center gap-3">
            {{-- Custom radio visual indicator --}}
            <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-brand flex items-center justify-center transition-colors">
                <div class="w-2 h-2 rounded-full bg-brand scale-0 peer-checked:scale-100 transition-transform"></div>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">{{ $label }}</span>
        </div>

        @if($hint)
            <span class="text-[11px] text-gray-400 italic leading-tight max-w-[150px] text-right">{{ $hint }}</span>
        @endif
    </div>
</label>
