// Shared open/close behaviour for the navbar dropdown panels
// (notifications + mini-cart). Keeps the two dropdowns in sync:
// toggle -> open -> focus close button; close -> focus trigger button.
export default function createMenuToggle(config) {
    return {
        open: false,
        _buttonRef: config.buttonRef,
        _closeRef: config.closeRef,
        _openEvent: config.openEvent,

        toggle() {
            if (this.open) {
                this.close();
                return;
            }
            this.openPanel();
        },

        openPanel() {
            this.open = true;
            this.$dispatch('navbar-dropdown-opened', this.$root);
            this.$nextTick(() => {
                const el = this.$refs[this._closeRef];
                if (el) el.focus();
            });
            this.$dispatch(this._openEvent);
        },

        close() {
            if (!this.open) return;
            this.open = false;
            this.$nextTick(() => {
                const el = this.$refs[this._buttonRef];
                if (el) el.focus();
            });
        },
    };
}
