@props(['align' => 'right', 'width' => '64', 'navigates' => false, 'panelClass' => null])

@php
    $alignment = $align === 'right' ? 'end-0' : 'start-0';
    $widthClasses = match ($width) {
        '48' => 'w-48',
        '56' => 'w-56',
        '64' => 'w-64',
        '72' => 'w-72',
        '80' => 'w-80',
        default => $width,
        };
    $panelClasses = $panelClass ?? "absolute z-[60] mt-2 {$alignment} {$widthClasses} max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-gray-200 bg-white text-gray-800 shadow-lg ring-1 ring-black/5";
@endphp

<div
    class="navbar-dropdown relative"
    x-data="navbarDropdown()"
    @mouseenter="onMouseEnter"
    @mouseleave="onMouseLeave"
    @click.outside="closeMenu()"
    @keydown.escape.window="closeMenu()"
>
    <div @click="toggle()" @keydown="onTriggerKeydown">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-cloak
        role="menu"
        @keydown="onPanelKeydown"
        class="{{ $panelClasses }}"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1 scale-95 origin-top"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
    >
        {{ $content }}
    </div>
</div>
