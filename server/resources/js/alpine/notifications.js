import createMenuToggle from './menuToggle';

// Notifications bell + panel (logged-in users only).
// Blade passes the inbox as a JSON argument: x-data="notificationsDropdown(@js($items))".
export default function notificationsDropdown(items) {
    return {
        ...createMenuToggle({ buttonRef: 'bellBtn', closeRef: 'closeBtn', openEvent: 'notifications-opened' }),
        items,

        get unreadCount() {
            return this.items.filter((item) => !item.read).length;
        },

        get badgeLabel() {
            return this.unreadCount > 9 ? '9+' : String(this.unreadCount);
        },

        markRead(id) {
            // TODO(backend): POST mark-as-read; the server must authorize the owner of the inbox.
            const item = this.items.find((i) => i.id === id);
            if (item) item.read = true;
        },

        markAllRead() {
            // TODO(backend): POST mark-all-as-read for auth()->user().
            this.items = this.items.map((item) => ({ ...item, read: true }));
        },

        dismiss(id) {
            // TODO(backend): DELETE the notification; only the owner may dismiss it.
            this.items = this.items.filter((i) => i.id !== id);
        },
    };
}
