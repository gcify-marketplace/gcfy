// Shared Messenger-style chat logic (buyer chat dock + seller inbox).
// One implementation for: draft state, send, auto-scroll, Enter / Shift+Enter,
// empty-message send gating and the emoji/like composer actions.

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
            this.messages.push({ id: Date.now(), from: 'me', body: text, time: 'Now' });
            this.$nextTick(() => this.scrollThread());
        },

        scrollThread() {
            const el = this.$refs.thread;
            if (el) el.scrollTop = el.scrollHeight;
        },

        insertEmoji() {
            // Cycle through a tiny emoji set so the picker button is functional without a backend.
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
