// Shared Messenger-style chat logic (buyer chat dock + unified / seller / vendor inbox).
// One implementation for: draft state, send, smart auto-scroll, Enter / Shift+Enter,
// empty-message gating, the emoji picker, the like button and day dividers.
//
// Saving: the component that spreads chatBox() provides `conversationId` (a number) and `messages`.
// With a conversationId, send() saves to POST /messages/{id} and pollThread() fetches new
// messages from GET /messages/{id}?after=lastId (ChatController). Without one, it stays local.
import { send as apiSend } from '../api';

// Same limit as the server (ChatController: max:1000, messages.body VARCHAR(1000)).
export const MAX_LENGTH = 1000;

// A small built-in picker: no library, works offline, every emoji saves (utf8mb4 database).
export const EMOJI_GROUPS = [
    { key: 'smileys', label: 'Smileys', icon: '😀', emojis: ['😀', '😃', '😄', '😁', '😆', '😅', '😂', '🤣', '😊', '🙂', '😉', '😍', '🥰', '😘', '😋', '😎', '🤩', '🥳', '🤔', '🤗', '🤭', '😐', '😶', '🙄', '😏', '😴', '😮', '😯', '😲', '🥺', '😢', '😭', '😤', '😡', '🤯', '😳', '🥹', '😇'] },
    { key: 'gestures', label: 'Gestures', icon: '👍', emojis: ['👍', '👎', '👌', '✌️', '🤞', '🤙', '👋', '🙌', '👏', '🙏', '🤝', '💪', '👀', '🫶', '☝️', '👉', '👈', '✋'] },
    { key: 'hearts', label: 'Hearts', icon: '❤️', emojis: ['❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '💕', '💖', '💯', '✨', '🔥', '⭐', '🎉', '✅', '❌', '❓'] },
    { key: 'campus', label: 'Campus', icon: '📚', emojis: ['📚', '📖', '📝', '✏️', '🖊️', '📐', '📏', '🎒', '🎓', '🏫', '💻', '🖥️', '📱', '🔌', '🎧', '👕', '👔', '🥼', '👟', '⏰', '📍', '🗓️', '💵', '💸', '🛍️', '📦'] },
    { key: 'food', label: 'Food', icon: '🍔', emojis: ['☕', '🧋', '🥤', '🍔', '🍟', '🍕', '🌭', '🍜', '🍚', '🍗', '🥪', '🍩', '🍪', '🍰', '🍦', '🍎', '🍌', '🥭'] },
];

const RECENT_KEY = 'gcfy.recentEmojis';

function readRecent() {
    try {
        const list = JSON.parse(window.localStorage.getItem(RECENT_KEY) || '[]');
        return Array.isArray(list) ? list.slice(0, 16) : [];
    } catch {
        return [];
    }
}

// True for a short message made only of emoji (shown big, without a bubble, like Messenger).
export function isEmojiOnly(text) {
    const value = String(text || '').replace(/\s+/g, '');
    if (!value || value.length > 24) return false;
    try {
        return /^(?:\p{Extended_Pictographic}|\p{Emoji_Modifier}|\p{Regional_Indicator}|‍|️|⃣|[#*0-9])+$/u.test(value)
            && /\p{Extended_Pictographic}|\p{Regional_Indicator}/u.test(value);
    } catch {
        return false;
    }
}

export default function chat() {
    return {
        draft: '',
        notice: '',
        sending: 0,
        maxLength: MAX_LENGTH,
        emojiOpen: false,
        emojiGroup: 'smileys',
        emojiGroups: EMOJI_GROUPS,
        recentEmojis: readRecent(),

        canSend() {
            const text = this.draft.trim();
            return text.length > 0 && text.length <= MAX_LENGTH;
        },

        remaining() {
            return MAX_LENGTH - this.draft.length;
        },

        send() {
            const text = this.draft.trim();
            if (!text) return;
            if (text.length > MAX_LENGTH) {
                this.notice = 'Messages can be up to ' + MAX_LENGTH + ' characters.';
                return;
            }
            this.emojiOpen = false;
            this.sendMessage(text);
            this.draft = '';
            this.$nextTick(() => this.resizeComposer());
        },

        sendMessage(text) {
            const temp = { id: 'tmp-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6), from: 'me', body: text, time: 'Sending...', day: 'Today', pending: true };
            this.messages.push(temp);
            this.$nextTick(() => this.scrollThread(true));

            if (!this.conversationId) return;

            this.sending++;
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
                    // Give the text back (unless the user already typed something new) so nothing is lost.
                    if (!this.draft.trim()) this.draft = text;
                    this.notice = error.status === 429 ? 'You are sending messages too fast. Wait a moment and try again.' : (error.message || 'Message not sent. Try again.');
                    this.$nextTick(() => this.resizeComposer());
                })
                .finally(() => { this.sending = Math.max(0, this.sending - 1); });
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
                    const stick = this.nearBottom();
                    this.messages.push(...fresh);
                    // Only follow new messages when the reader is already at the bottom (not while scrolling back).
                    this.$nextTick(() => this.scrollThread(stick));
                })
                .catch(() => {});
        },

        nearBottom() {
            const el = this.$refs.thread;
            return !el || el.scrollHeight - el.scrollTop - el.clientHeight < 80;
        },

        scrollThread(force = true) {
            const el = this.$refs.thread;
            if (el && force) el.scrollTop = el.scrollHeight;
        },

        composer() {
            return document.getElementById(this.inputId);
        },

        // Grow the textarea with its content (up to its max-height), shrink back after sending.
        resizeComposer() {
            const el = this.composer();
            if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 128) + 'px';
        },

        toggleEmoji() {
            this.emojiOpen = !this.emojiOpen;
            if (this.emojiOpen && this.recentEmojis.length && this.emojiGroup === 'smileys') this.emojiGroup = 'recent';
        },

        pickerEmojis() {
            if (this.emojiGroup === 'recent') return this.recentEmojis;
            return (this.emojiGroups.find((g) => g.key === this.emojiGroup) || this.emojiGroups[0]).emojis;
        },

        // Insert at the caret (not always at the end), keep focus in the box, remember it as recent.
        insertEmoji(emoji) {
            const el = this.composer();
            const value = this.draft || '';
            if (value.length + emoji.length > MAX_LENGTH) return;
            const start = el && typeof el.selectionStart === 'number' ? el.selectionStart : value.length;
            const end = el && typeof el.selectionEnd === 'number' ? el.selectionEnd : value.length;
            this.draft = value.slice(0, start) + emoji + value.slice(end);
            this.$nextTick(() => {
                if (!el) return;
                el.focus();
                const caret = start + emoji.length;
                el.setSelectionRange(caret, caret);
                this.resizeComposer();
            });
            this.recentEmojis = [emoji, ...this.recentEmojis.filter((e) => e !== emoji)].slice(0, 16);
            try { window.localStorage.setItem(RECENT_KEY, JSON.stringify(this.recentEmojis)); } catch { /* private mode */ }
        },

        toggleLike() {
            // Like button shows only while the input is empty; it sends a quick reaction.
            if (!this.draft.trim()) this.sendMessage('👍');
        },

        isEmojiOnly(text) {
            return isEmojiOnly(text);
        },

        senderChanged(i) {
            if (i === 0 || this.dayChanged(i)) return true;
            return this.messages[i - 1].from !== this.messages[i].from;
        },

        // A "Today" / "Yesterday" / "Nov 27" divider before the first message of each day.
        dayChanged(i) {
            const day = this.messages[i] && this.messages[i].day;
            if (!day) return false;
            return i === 0 || (this.messages[i - 1] && this.messages[i - 1].day) !== day;
        },

        onComposerKeydown(event) {
            // While an input method (e.g. Japanese / Chinese keyboards) is composing, Enter confirms the word.
            if (event.isComposing || event.keyCode === 229) return;
            if (event.key === 'Escape' && this.emojiOpen) {
                event.preventDefault();
                this.emojiOpen = false;
                return;
            }
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                this.send();
            }
        },
    };
}
