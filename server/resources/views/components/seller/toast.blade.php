{{-- Shared seller toast. Dispatch `toast` with { message } from any page, e.g. $dispatch('toast', { message: 'Saved' }). --}}
<div
    x-data="{ show: false, message: '', _timer: null }"
    x-on:toast.window="message = ($event.detail && $event.detail.message) ? $event.detail.message : 'Done.'; show = true; clearTimeout(this._timer); this._timer = setTimeout(() => { show = false }, 3000)"
    x-show="show"
    x-cloak
    x-transition.opacity.duration.150ms
    role="status"
    aria-live="polite"
    class="fixed z-[300] max-w-xs rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 shadow-lg right-3 sm:right-6" style="bottom: calc(4.5rem + env(safe-area-inset-bottom, 0px));"
>
    <span x-text="message"></span>
</div>
