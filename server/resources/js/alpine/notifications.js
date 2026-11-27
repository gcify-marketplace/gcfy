import createMenuToggle from './menuToggle';

// Notifications bell + panel (logged-in users only).
// Blade passes the inbox and the action URLs: x-data="notificationsDropdown(@js($items), @js($urls))".
// Changes show at once; the server (NotificationController) saves them and checks the owner.
export default function notificationsDropdown(items, urls = {}) {
    const send = (method, url) => {
        if (!url) return;
        fetch(url, {
            method,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': urls.csrf || '' },
            keepalive: true, // still sent when the click navigates to the notification's page
        }).catch(() => {});
    };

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
            const item = this.items.find((i) => i.id === id);
            if (item && !item.read) {
                item.read = true;
                send('POST', urls.read?.replace('__ID__', id));
            }
        },

        openItem(item, event) {
            this.markRead(item.id);
            if (!item.href || !document.getElementById('messenger-root')) return;

            try {
                const parsed = new URL(item.href, window.location.origin);
                const openChatId = parsed.searchParams.get('open_chat');
                if (openChatId) {
                    event?.preventDefault();
                    const storeMatch = parsed.pathname.match(/^\/(?:vendor|u)\/(\d+)$/);
                    const store = storeMatch ? Number(storeMatch[1]) : null;
                    this.close();
                    window.dispatchEvent(new CustomEvent('open-chat', {
                        detail: { conversationId: Number(openChatId), store },
                    }));
                }
            } catch (e) { /* invalid URL: fall back to normal navigation */ }
        },

        markAllRead() {
            this.items = this.items.map((item) => ({ ...item, read: true }));
            send('POST', urls.readAll);
        },

        dismiss(id) {
            this.items = this.items.filter((i) => i.id !== id);
            send('DELETE', urls.destroy?.replace('__ID__', id));
        },
    };
}
