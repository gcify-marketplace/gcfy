{{--
    Sticky Action Bar Component
    Usage: <x-ui.sticky-action-bar> [Button/Content Slot] </x-ui.sticky-action-bar>
    Add 'pb-24' to the parent container to avoid content overlap.
--}}
<div {{ $attributes->merge(['class' => 'fixed bottom-0 inset-x-0 z-40 bg-brand text-white shadow-[0_-4px_20px_rgba(0,0,0,0.1)]']) }}>
    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4">
            {{ $slot }}
        </div>
    </div>
</div>
