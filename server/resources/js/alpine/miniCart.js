import createMenuToggle from './menuToggle';

// Navbar cart icon + mini-cart dropdown (logged-in users only).
// Blade passes the cart snapshot: x-data="miniCart(@js($items))".
export default function miniCart(items) {
    const base = createMenuToggle({ buttonRef: 'cartBtn', closeRef: 'closeBtn', openEvent: 'mini-cart-opened' });

    return {
        ...base,
        lastAdded: null,
        items,

        get count() {
            return this.items.reduce((total, item) => total + (Number(item.qty) || 0), 0);
        },

        get subtotal() {
            return this.items
                .filter((item) => (item.availability || 'available') === 'available')
                .reduce((total, item) => total + (Number(item.price) || 0) * (Number(item.qty) || 0), 0);
        },

        get recentItems() {
            return [...this.items].sort((a, b) => (b.added || 0) - (a.added || 0)).slice(0, 5);
        },

        get extraCount() {
            return Math.max(0, this.items.length - 5);
        },

        get badgeLabel() {
            return this.count > 9 ? '9+' : String(this.count);
        },

        openPanel() {
            this.lastAdded = null;
            base.openPanel.call(this);
        },

        removeItem(id) {
            // Remove on the server (DELETE /cart/items/{id}); put the row back if it fails.
            const before = this.items;
            this.items = this.items.filter((item) => item.id !== id);
            window.gcfyCart.remove(id).catch(() => { this.items = before; });
        },

        highlight($event) {
            const detail = ($event && $event.detail) || {};
            // The server sends back the saved cart line; add it, or replace the existing row.
            if (detail.item) {
                const others = this.items.filter((item) => item.id !== detail.item.id);
                this.items = [...others, detail.item];
            }
            window.clearTimeout(this._highlightTimer);
            this.lastAdded = detail.id ?? null;
            base.openPanel.call(this);
            this._highlightTimer = window.setTimeout(() => { this.lastAdded = null; }, 2000);
        },
    };
}
