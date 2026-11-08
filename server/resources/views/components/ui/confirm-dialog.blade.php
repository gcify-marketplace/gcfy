{{--
    Reusable confirmation dialog.
    Opens on the window event named by $event (for example: open-mark-sold).

    TODO(backend): confirmation is a stub. The real action still needs a route,
    controller logic, and server-side role + ownership authorization.
--}}
@props([
    'event',
    'title',
    'message',
    'confirmLabel' => 'Confirm',
    'danger' => false,
])

@php
    $id = 'confirm-'.\Illuminate\Support\Str::slug($event);
@endphp

<div
    x-data="{
        isOpen: false,
        lastId: null,
        _prev: null,
        open(event) {
            this.lastId = (event && event.detail && event.detail.id != null) ? event.detail.id : null;
            this._prev = document.activeElement;
            this.isOpen = true;
            const sw = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.overflow = 'hidden';
            if (sw > 0) document.body.style.paddingRight = sw + 'px';
            this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
        },
        close() {
            this.isOpen = false;
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            this.$nextTick(() => this._prev && this._prev.focus ? this._prev.focus() : null);
        },
        requestClose() { this.close(); },
        confirm() {
            this.$dispatch('{{ $event }}-confirmed', { id: this.lastId });
            this.close();
        },
        trapFocus(e) {
            if (!this.isOpen) return;
            const scope = this.$root.querySelector('[data-modal-panel]');
            if (!scope) return;
            const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]):not([type=hidden]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\"-1\"])')).filter((n) => n.offsetParent !== null);
            if (!nodes.length) return;
            const first = nodes[0];
            const last = nodes[nodes.length - 1];
            if (e.shiftKey && (document.activeElement === first || document.activeElement === scope)) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }"
    x-on:{{ $event }}.window="open($event)"
    class="contents"
>
    <x-ui.modal max-width="max-w-md" :sheet="false" :labelledby="$id.'-title'" :describedby="$id.'-desc'">
        <div class="p-6 sm:p-8">
            <h2 id="{{ $id }}-title" class="text-lg font-bold text-gray-900">{{ $title }}</h2>
            <p id="{{ $id }}-desc" class="mt-2 text-sm text-gray-600">{{ $message }}</p>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">
                    Cancel
                </x-ui.button>
                <button
                    type="button"
                    @click="confirm()"
                    class="inline-flex w-full items-center justify-center rounded-md px-4 py-2 text-sm font-medium text-white transition focus:outline-none focus:ring-2 focus:ring-offset-2 sm:w-auto {{ $danger ? 'bg-red-600 hover:bg-red-700 focus:ring-red-600' : 'bg-brand hover:opacity-90 focus:ring-brand' }}"
                >
                    {{ $confirmLabel }}
                </button>
            </div>
        </div>
    </x-ui.modal>
</div>
