{{--
    Reusable modal shell (presentational).

    Requires an ancestor Alpine scope that provides:
      - isOpen (bool)
      - requestClose() (function)
      - trapFocus($event) (function)

    Props:
      - maxWidth: Tailwind max-width class for the panel
      - labelledby / describedby: ids for aria-labelledby / aria-describedby
      - sheet: full-screen sheet on mobile (default true)

    Animation is limited to the modal + backdrop (opacity/transform).
--}}
@props(['maxWidth' => 'max-w-5xl', 'labelledby' => null, 'describedby' => null, 'sheet' => true])

<div
    x-show="isOpen"
    x-cloak
    x-on:keydown.escape.window="isOpen && requestClose()"
    x-on:keydown.tab="trapFocus($event)"
    class="fixed inset-0 z-[200] overflow-y-auto"
    role="dialog"
    aria-modal="true"
    @if ($labelledby) aria-labelledby="{{ $labelledby }}" @endif
    @if ($describedby) aria-describedby="{{ $describedby }}" @endif
>
    {{-- Backdrop --}}
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        aria-hidden="true"
        @click.self="requestClose()"
    ></div>

    {{-- Panel wrapper (clicking the empty area closes, same as the backdrop) --}}
    <div class="flex min-h-full items-center justify-center p-0 sm:p-6" @click.self="requestClose()">
        <div
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            tabindex="-1"
            data-modal-panel
            class="relative flex w-full flex-col overflow-hidden bg-white shadow-2xl outline-none {{ $maxWidth }} {{ $sheet ? 'h-[100dvh] max-h-none rounded-none sm:h-auto sm:max-h-[90vh] sm:rounded-[2rem]' : 'max-h-[90vh] rounded-[2rem]' }}"
        >
            {{ $slot }}
        </div>
    </div>
</div>
