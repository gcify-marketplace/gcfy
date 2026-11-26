// Accessible custom select used by <x-ui.select>.
// The native <select> remains the form source of truth; this drives the trigger + teleported listbox.
export default function uiSelect(initial = {}) {
    return {
        open: false,
        selected: '',
        displayLabel: '',
        options: [],
        highlighted: null,
        id: '',
        panelStyle: '',
        error: !!initial.error,
        _attrObserver: null,
        _observer: null,
        _onResize: null,
        _onScroll: null,

        init() {
            const native = this.$refs.native;
            this.id = native.id || 'ui-select';
            this.error = native.getAttribute('aria-invalid') === 'true' || this.error;
            this.refreshOptions();
            this.displayLabel = this.computeDisplay();

            this._attrObserver = new MutationObserver(() => {
                this.error = native.getAttribute('aria-invalid') === 'true';
            });
            this._attrObserver.observe(native, { attributes: true, attributeFilter: ['aria-invalid'] });

            this._observer = new MutationObserver(() => this.refreshOptions());
            this._observer.observe(native, {
                childList: true,
                subtree: true,
                attributes: true,
                attributeFilter: ['disabled', 'selected', 'label', 'value'],
            });

            this._onResize = () => { if (this.open) this.positionPanel(); };
            this._onScroll = () => { if (this.open) this.positionPanel(); };
            window.addEventListener('resize', this._onResize, { passive: true });
            window.addEventListener('scroll', this._onScroll, { passive: true, capture: true });
        },

        destroy() {
            if (this._attrObserver) this._attrObserver.disconnect();
            if (this._observer) this._observer.disconnect();
            if (this._onResize) window.removeEventListener('resize', this._onResize);
            if (this._onScroll) window.removeEventListener('scroll', this._onScroll, true);
        },

        refreshOptions() {
            const native = this.$refs.native;
            this.options = Array.from(native.options).map((o, index) => ({
                value: o.value,
                label: o.label || o.text,
                disabled: o.disabled,
                index,
            }));
            this.selected = native.value;
            this.displayLabel = this.computeDisplay();
        },

        computeDisplay() {
            const native = this.$refs.native;
            const current = this.options.find((o) => o.value === native.value);
            return current ? current.label : '';
        },

        toggle() { this.open ? this.close() : this.openPanel(); },

        openPanel() {
            if (this.$refs.trigger.getAttribute('aria-disabled') === 'true') return;
            window.dispatchEvent(new CustomEvent('ui-select-open', { detail: { id: this.id } }));
            this.open = true;
            this.$nextTick(() => {
                this.positionPanel();
                this.highlightSelected();
                requestAnimationFrame(() => this.positionPanel());
            });
        },

        close() { this.open = false; },

        positionPanel() {
            const trigger = this.$refs.trigger;
            const panel = this.$refs.panel;
            if (!trigger || !panel) return;

            const r = trigger.getBoundingClientRect();
            const panelHeight = panel.offsetHeight;
            const spaceBelow = window.innerHeight - r.bottom;
            const flip = spaceBelow < panelHeight + 8 && r.top > panelHeight + 8;
            const top = flip ? r.top - panelHeight - 4 : r.bottom + 4;
            const left = Math.max(8, Math.min(r.left, window.innerWidth - r.width - 8));

            this.panelStyle = `top: ${top}px; left: ${left}px; width: ${r.width}px; max-width: calc(100vw - 16px); z-index: 300;`;
        },

        highlightSelected() {
            const native = this.$refs.native;
            const opt = this.options.find((o) => o.value === native.value);
            if (opt) this.highlighted = opt.value;
        },

        highlightFirst() { this.highlighted = this.options.find((o) => !o.disabled)?.value ?? null; },

        highlightLast() {
            const arr = this.options.filter((o) => !o.disabled);
            this.highlighted = arr[arr.length - 1]?.value ?? null;
        },

        move(dir) {
            const enabled = this.options.filter((o) => !o.disabled);
            const idx = enabled.findIndex((o) => o.value === this.highlighted);
            const next = enabled[Math.min(Math.max(idx + dir, 0), enabled.length - 1)];
            if (!next) return;
            this.highlighted = next.value;
            const optionIndex = this.options.findIndex((o) => o.value === next.value);
            this.$refs.panel?.querySelectorAll('[role="option"]')[optionIndex]?.scrollIntoView({ block: 'nearest' });
        },

        selectOption(option) {
            const native = this.$refs.native;
            native.value = option.value;
            native.dispatchEvent(new Event('change', { bubbles: true }));
            native.dispatchEvent(new Event('input', { bubbles: true }));
            this.selected = option.value;
            this.displayLabel = option.label;
            this.close();
            this.$refs.trigger.focus();
        },

        selectHighlighted() {
            const opt = this.options.find((o) => o.value === this.highlighted);
            if (opt && !opt.disabled) this.selectOption(opt);
        },
    };
}
