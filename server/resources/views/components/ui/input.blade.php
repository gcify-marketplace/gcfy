{{--
    Reusable UI Input.
    Usage: <x-ui.input name="username" label="Username" icon="user" />
    Design: Minimalist bottom-border style
--}}
@props(['label' => null, 'name' => null, 'icon' => null, 'type' => 'text', 'value' => null])

<div class="space-y-1">
    @if($label)
        <label class="text-sm font-medium text-gray-700 flex items-center gap-2">
            @if($icon)
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
                </svg>
            @endif
            {{ $label }}
        </label>
    @endif

    <input {{ $attributes->merge([
        'type' => $type,
        'name' => $name,
        'value' => $value,
        'class' => 'w-full px-0 py-2 border-0 border-b border-gray-300 bg-transparent focus:ring-0 focus:border-brand outline-none transition'
    ]) }}>
</div>
