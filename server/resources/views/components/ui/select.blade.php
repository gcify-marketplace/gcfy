@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'for' => null,
    'placeholder' => 'Select an option',
    'value' => null,
    'size' => 'default',
    'width' => 'full',
    'required' => false,
    'disabled' => false,
    'error' => false,
    'options' => null, // optional array of ['value' => ..., 'label' => ..., 'disabled' => bool]
])

@php
    $id ??= $name ? 'ui-select-'.$name : 'ui-select-'.uniqid();
    $label ??= null;
    $classes = match ($size) {
        'compact' => 'h-11 px-3 text-xs',
        default => 'h-11 px-4 text-sm',
    };
    $widthClass = $width === 'auto' ? 'w-auto' : 'w-full';
@endphp

<div
    class="ui-select {{ $widthClass }}"
    x-data="uiSelect({ error: {{ $error ? 'true' : 'false' }} })"
    @ui-select-open.window="if ($event.detail?.id !== id) close()"
    @keydown.escape.window="if (open) close()"
    @click.outside="if (open) close()"
>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-bold text-gray-900">{{ $label }}</label>
    @endif

    {{-- Native select: real submission target. Visually hidden but still usable without JS. --}}
    <select x-ref="native" id="{{ $id }}" @if(! is_null($name) && $name !== '') name="{{ $name }}" @endif aria-hidden="true"
            @if ($error) aria-invalid="true" @endif
            {{ $attributes->merge(['class' => 'ui-select-native sr-only-focusable border-0 focus:ring-0 focus:outline-none']) }}>
        @if ($options)
            @foreach ($options as $option)
                <option value="{{ $option['value'] }}" @disabled($option['disabled'] ?? false) @selected((string)$option['value'] === (string)($value ?? ''))>{{ $option['label'] }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    {{-- Custom trigger + listbox (Alpine-enhanced) --}}
    <div x-ref="field" class="relative {{ $widthClass }}">
        <button type="button" x-ref="trigger" data-test="trigger"
            @if($attributes->get('aria-label')) aria-label="{{ $attributes->get('aria-label') }}" @endif
            role="combobox"
            aria-autocomplete="list"
            :aria-expanded="open"
            :aria-invalid="error"
            :aria-disabled="{{ $disabled ? 'true' : 'false' }}"
            :aria-controls="id + '-listbox'"
            :aria-activedescendant="highlighted ? id + '-option-' + options.findIndex(option => option.value === highlighted) : null"
            @if ($required) aria-required="true" @endif
            :disabled="{{ $disabled ? 'true' : 'false' }}"
            @disabled($disabled)
            @click="toggle()"
            @keydown.enter.prevent="toggle()"
            @keydown.space.prevent="toggle()"
            @keydown.arrow-down.prevent="open ? move(1) : openPanel()"
            @keydown.arrow-up.prevent="open ? move(-1) : openPanel()"
            @keydown.home.prevent="open ? highlightFirst() : null"
            @keydown.end.prevent="open ? highlightLast() : null"
            @keydown.tab.prevent="close(); $event.target.blur()"
            class="ui-select-trigger group flex w-full items-center justify-between gap-2 text-left border {{ $error ? '!border-red-400 ring-red-200' : 'border-gray-300' }} bg-white {{ $classes }} rounded-xl font-medium text-gray-900 outline-none transition hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand disabled:cursor-not-allowed disabled:opacity-60 {{ $error ? 'focus:!border-red-400 focus:!ring-red-200' : '' }}"
            :class="error ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
        >
            <span x-ref="display" class="min-w-0 flex-1 truncate text-left" :class="error ? 'text-red-600' : ''" x-text="displayLabel || '{{ $placeholder }}'">{{ $placeholder }}</span>
            <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>

        {{-- Teleported listbox --}}
        <template x-teleport="body">
            <ul x-ref="panel" x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                id="{{ $id }}-listbox" role="listbox" :aria-labelledby="id + '-label'"
                class="ui-select-panel scrollbar-hide fixed z-[300] max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-lg outline-none"
                :style="panelStyle"
                @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.home.prevent="highlightFirst()" @keydown.end.prevent="highlightLast()" @keydown.enter.prevent="selectHighlighted()" @keydown.escape.prevent="close(); $refs.trigger.focus()" @keydown.tab.prevent="close(); $refs.trigger.blur()">
                <template x-for="(option, index) in options" :key="option.value">
                    <li role="option" :id="id + '-option-' + index" :aria-selected="option.value === selected" :aria-disabled="option.disabled"
                        @click="if (!option.disabled) selectOption(option)"
                        @mouseenter="highlighted = option.value"
                        :class="[ 'flex cursor-pointer items-center text-left {{ $size === 'compact' ? 'px-3' : 'px-4' }} py-2.5 text-sm text-gray-700 hover:bg-gray-50', option.value === selected ? 'bg-brand/10 text-brand font-semibold' : '', option.disabled ? 'cursor-not-allowed opacity-50' : '']"
                        x-text="option.label"></li>
                </template>
            </ul>
        </template>
    </div>
</div>

<style>
    .ui-select-native {
        position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0; clip-path: inset(50%);
    }
    .ui-select-trigger[aria-disabled="true"] { cursor: not-allowed; opacity: 0.6; }
</style>


