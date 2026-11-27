import createMenuToggle from './menuToggle';

// Notifications bell + panel (logged-in users only), with two tabs like Shopee: Notifications | Messages.
// Blade passes the inbox, the action URLs and the recent chats (ChatService::recent):
// x-data="notificationsDropdown(@js($items), @js($urls), @js($chats))".
// Chat alerts (type "message") live in the Messages tab, so the Notifications tab keeps orders, returns, payouts.
// Changes show at once; the server (NotificationController) saves them and checks the owner.
export default function notificationsDropdown(items, urls = {}, chats = { rows: [], unread: 0 }) {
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
        // Everything except chat alerts: those are the Messages tab.
        items: (items || []).filter((item) => item.type !== 'message'),
        chats: (chats && chats.rows) || [],
        chatUnread: (chats && chats.unread) || 0,
        tab: 'notifications',

        get unreadCount() {
            return this.items.filter((item) => !item.read).length;
        },

        // Bell badge = unread notifications + conversations with unread messages.
        get totalUnread() {
            return this.unreadCount + this.chatUnread;
        },

        get badgeLabel() {
            return this.totalUnread > 9 ? '9+' : String(this.totalUnread);
        },

        // Notifications | Messages tabs.
        showTab(name) {
            this.tab = name;
        },

        openChat(chat) {
            if (chat.unread) {
                chat.unread = false;
                this.chatUnread = Math.max(0, this.chatUnread - 1);
            }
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
