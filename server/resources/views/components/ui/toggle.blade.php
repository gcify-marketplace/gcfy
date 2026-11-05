{{-- Reusable toggle switch.
     Props: label, description, name, checked (bool), locked (bool). --}}
@props(['label' => '', 'description' => '', 'name' => '', 'checked' => false, 'locked' => false])

<div class="flex items-center justify-between gap-4 p-5 bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="min-w-0">
        <p class="text-sm font-semibold text-gray-900">{{ $label }}</p>
        <p class="text-sm text-gray-500 mt-1">{{ $description }}</p>
    </div>
    <button type="button"
            role="switch"
            x-data="{ on: {{ $checked ? 'true' : 'false' }} }"
            :aria-checked="on.toString()"
            @click="if (!{{ $locked ? 'true' : 'false' }}) { on = !on; $dispatch('toggle-changed', { name: '{{ $name }}', value: on }); }"
            :class="on ? 'bg-brand' : 'bg-gray-300'"
            class="relative inline-flex h-6 w-11 shrink-0 rounded-full transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 {{ $locked ? 'cursor-not-allowed opacity-60' : '' }}"
            aria-label="{{ $label }}">
        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200 motion-reduce:transform-none"
              :class="on ? 'translate-x-5' : 'translate-x-0.5'"></span>
    </button>
</div>
