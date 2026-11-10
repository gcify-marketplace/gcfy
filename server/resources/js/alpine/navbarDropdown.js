// Shared behaviour for every navbar dropdown (nav submenus + split-trigger menus).
// One open at a time; hover intent (80ms) and grace (150ms); full keyboard control.
// Reduced-motion honoured via a `reduce` flag (classes fall back to simple x-transition).

export default function navbarDropdown() {
    return {
        open: false,
        reduce: false,
        _openTimer: null,
        _closeTimer: null,
        _panel: null,

        init() {
            this.reduce = window.matchMedia
                && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Another dropdown opened: close this one. Ignore the event we
            // dispatch ourselves.
            window.addEventListener('navbar-dropdown-opened', (event) => {
                if (event.detail && event.detail !== this.$root) {
                    this.open = false;
                }
            });

            // Close after any click inside the panel that lands on a link/button.
            this._panel = this.$el.querySelector('[role="menu"]');
            if (this._panel) {
                this._panel.addEventListener('click', (event) => {
                    const item = event.target.closest('a, button[data-close]');
                    if (item) {
                        this.open = false;
                    }
                });
            }
        },

        openMenu() {
            window.clearTimeout(this._openTimer);
            this.open = true;
            this.$dispatch('navbar-dropdown-opened', this.$root);
        },

        closeMenu() {
            window.clearTimeout(this._closeTimer);
            this.open = false;
        },

        toggle() {
            if (this.open) {
                this.closeMenu();
                return;
            }
            this.openMenu();
        },

        onMouseEnter() {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            window.clearTimeout(this._closeTimer);
            window.clearTimeout(this._openTimer);
            this._openTimer = window.setTimeout(() => this.openMenu(), 80);
        },

        onMouseLeave() {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            window.clearTimeout(this._openTimer);
            window.clearTimeout(this._closeTimer);
            this._closeTimer = window.setTimeout(() => this.closeMenu(), 150);
        },

        onTriggerKeydown(event) {
            if (event.key === 'Escape' && this.open) {
                event.preventDefault();
                this.closeMenu();
                this.$nextTick(() => {
                    this.focusTrigger();
                });
                return;
            }

            if (event.key === 'ArrowDown' && ! this.open) {
                event.preventDefault();
                this.openMenu();
                this.$nextTick(() => this.focusItem(0));
            }
        },

        onPanelKeydown(event) {
            const items = Array.from(this.$root.querySelectorAll('[role="menu"] a, [role="menu"] button'));
            if (! items.length) return;

            const current = items.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                event.preventDefault();
                this.closeMenu();
                this.$nextTick(() => {
                    this.focusTrigger();
                });
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                this.focusItem(current < 0 ? 0 : (current + 1) % items.length, items);
                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();
                this.focusItem(current < 0 ? items.length - 1 : (current - 1 + items.length) % items.length, items);
                return;
            }

            if (event.key === 'Home') {
                event.preventDefault();
                this.focusItem(0, items);
                return;
            }

            if (event.key === 'End') {
                event.preventDefault();
                this.focusItem(items.length - 1, items);
            }
        },

        focusItem(index, items = null) {
            const list = items ?? Array.from(this.$root.querySelectorAll('[role="menu"] a, [role="menu"] button'));
            list[index]?.focus();
        },

        focusTrigger() {
            this.$root.querySelector('a, button')?.focus();
        },
    };
}
