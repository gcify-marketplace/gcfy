// Shared Messenger-style chat logic (buyer chat dock + seller/vendor inbox).
// One implementation for: draft state, send, auto-scroll, Enter / Shift+Enter,
// empty-message send gating and the emoji/like composer actions.
//
// Saving: the component that spreads chatBox() provides `conversationId` (a number) and `messages`.
// With a conversationId, send() saves to POST /messages/{id} and pollThread() fetches new
// messages from GET /messages/{id}?after=lastId (ChatController). Without one, it stays local.
import { send as apiSend } from '../api';

export default function chat() {
    return {
        draft: '',
        notice: '',
        emojis: ['👍', '😂', '❤️', '😮', '😅', '🙏'],

        canSend() {
            return this.draft.trim().length > 0;
        },

        send() {
            const text = this.draft.trim();
            if (!text) return;
            this.sendMessage(text);
            this.draft = '';
        },

        sendMessage(text) {
            const temp = { id: 'tmp-' + Date.now(), from: 'me', body: text, time: 'Sending...' };
            this.messages.push(temp);
            this.$nextTick(() => this.scrollThread());

            if (!this.conversationId) return;

            apiSend('POST', '/messages/' + this.conversationId, { body: text })
                .then((data) => {
                    const index = this.messages.findIndex((m) => m.id === temp.id);
                    // The poll may already have brought the saved message in: then just drop the temp one.
                    if (this.messages.some((m) => m.id === data.message.id)) {
                        if (index > -1) this.messages.splice(index, 1);
                    } else if (index > -1) {
                        this.messages.splice(index, 1, data.message);
                    }
                    this.notice = '';
                })
                .catch((error) => {
                    const index = this.messages.findIndex((m) => m.id === temp.id);
                    if (index > -1) this.messages.splice(index, 1);
                    this.draft = text;
                    this.notice = error.message;
                });
        },

        lastSavedId() {
            const saved = this.messages.filter((m) => typeof m.id === 'number');
            return saved.length ? saved[saved.length - 1].id : 0;
        },

        pollThread() {
            if (!this.conversationId || document.hidden) return Promise.resolve();
            return apiSend('GET', '/messages/' + this.conversationId + '?after=' + this.lastSavedId())
                .then((data) => {
                    const fresh = (data.messages || []).filter((m) => !this.messages.some((x) => x.id === m.id));
                    if (!fresh.length) return;
                    this.messages.push(...fresh);
                    this.$nextTick(() => this.scrollThread());
                })
                .catch(() => {});
        },

        scrollThread() {
            const el = this.$refs.thread;
            if (el) el.scrollTop = el.scrollHeight;
        },

        insertEmoji() {
            // Cycle through a tiny emoji set so the picker button is functional without a picker library.
            this.idx = (this.idx ?? -1) + 1;
            this.draft = (this.draft || '') + this.emojis[this.idx % this.emojis.length];
        },

        toggleLike() {
            // Like button shows only while the input is empty; it sends a quick reaction.
            if (!this.draft.trim()) this.sendMessage('👍');
        },

        senderChanged(i) {
            if (i === 0) return true;
            return this.messages[i - 1].from !== this.messages[i].from;
        },

        onComposerKeydown(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                this.send();
            }
        },
    };
}
