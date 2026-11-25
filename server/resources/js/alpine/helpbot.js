// Mock GC Campus Helpbot conversation.
// TODO(backend): replace the local matcher with a POST to the support bot endpoint;
// keep this file responsible only for rendering and session state.

export default function helpbot(payload = {}) {
    return {
        open: false,
        draft: '',
        messages: [],
        typing: false,
        error: '',
        lastQuestion: '',
        typingTimer: null,
        usedSuggestions: [],
        nextId: 1,
        payload,

        init() {
            this.messages.push({
                id: this.nextId++,
                from: 'bot',
                body: this.payload.greeting || '',
                actions: [],
                time: this.nowTime(),
            });
        },

        get quickReplies() {
            return this.showInitialChips ? (this.payload.quickReplies || []) : [];
        },

        get showInitialChips() {
            return this.messages.length <= 1 && !this.typing && !this.error;
        },

        get stripSuggestions() {
            return (this.payload.quickReplies || []).filter((question) => {
                return !this.usedSuggestions.some(
                    (used) => used.toLowerCase() === question.toLowerCase()
                );
            });
        },

        get showStrip() {
            return this.messages.length > 1 && this.stripSuggestions.length > 0;
        },

        get canSend() {
            return !!this.draft.trim() && !this.typing && this.draft.length <= 300;
        },

        get remaining() {
            return 300 - this.draft.length;
        },

        openPanel() {
            this.open = true;
            window.setTimeout(() => {
                this.resizeComposer();
                this.scrollThread();
                this.panelEl()?.focus({ preventScroll: true });
            }, 50);
        },

        closePanel() {
            if (!this.open) return;
            this.open = false;
            window.setTimeout(() => this.launcherEl()?.focus({ preventScroll: true }), 50);
        },

        send() {
            const text = this.draft.trim();
            if (!text || this.typing) return;
            this.ask(text);
        },

        ask(text) {
            const question = String(text).trim();
            if (!question) return;

            this.error = '';
            this.lastQuestion = question;
            this.draft = '';
            this.markSuggestionUsed(question);
            this.messages.push({ id: this.nextId++, from: 'me', body: question, actions: [], time: this.nowTime() });
            this.typing = true;
            this.scrollThread();

            this.typingTimer = window.setTimeout(() => this.respond(question), Number(this.payload.typingDelayMs) || 0);
        },

        respond(question) {
            this.typingTimer = null;

            try {
                const result = this.match(question);
                this.messages.push({
                    id: this.nextId++,
                    from: 'bot',
                    body: result.reply,
                    actions: result.actions || [],
                    time: this.nowTime(),
                });
            } catch (e) {
                this.error = 'Something went wrong. Please try again.';
            } finally {
                this.typing = false;
                this.$nextTick(() => {
                    this.resizeComposer();
                    this.scrollThread();
                });
            }
        },

        retry() {
            if (!this.lastQuestion) return;
            this.error = '';
            this.typing = true;
            this.scrollThread();
            this.typingTimer = window.setTimeout(() => this.respond(this.lastQuestion), Number(this.payload.typingDelayMs) || 0);
        },

        resetConversation() {
            if (this.typingTimer) window.clearTimeout(this.typingTimer);
            this.typingTimer = null;
            this.typing = false;
            this.error = '';
            this.lastQuestion = '';
            this.draft = '';
            this.usedSuggestions = [];
            this.messages = [];
            this.nextId = 1;
            this.messages.push({
                id: this.nextId++,
                from: 'bot',
                body: this.payload.greeting || '',
                actions: [],
                time: this.nowTime(),
            });
            this.$nextTick(() => {
                this.resizeComposer();
                this.scrollThread();
            });
        },

        match(text) {
            const normalized = this.normalize(text);

            if (!normalized) return this.fallback();

            const outOfScope = (this.payload.outOfScopeKeywords || []).find((keyword) => normalized.includes(keyword));
            if (outOfScope) {
                return {
                    reply: this.payload.outOfScopeReply,
                    actions: [this.payload.actions.contact],
                    handoff: true,
                };
            }

            const faqs = this.payload.faqs || [];
            const exact = faqs.find((faq) => faq.question.trim().toLowerCase() === String(text).trim().toLowerCase());
            if (exact) return { reply: exact.answer, actions: [], handoff: false };

            let best = null;
            let bestScore = 0;

            faqs.forEach((faq) => {
                const score = (faq.keywords || []).filter((keyword) => normalized.includes(keyword)).length;
                if (score > bestScore) {
                    bestScore = score;
                    best = faq;
                }
            });

            if (best) return { reply: best.answer, actions: [], handoff: false };

            return this.fallback();
        },

        fallback() {
            return {
                reply: this.payload.fallbackReply,
                actions: Object.values(this.payload.actions || {}),
                handoff: true,
            };
        },

        markSuggestionUsed(question) {
            const match = (this.payload.quickReplies || []).find(
                (suggestion) => suggestion.toLowerCase() === String(question).trim().toLowerCase()
            );

            if (match && !this.usedSuggestions.includes(match)) {
                this.usedSuggestions.push(match);
            }
        },

        nowTime() {
            return new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        },

        normalize(text) {
            return String(text)
                .toLowerCase()
                .replace(/[^\p{L}\p{N}\s]+/gu, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        },

        onKeydown(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                this.send();
            }
        },

        launcherEl() {
            return document.querySelector('[data-helpbot-launcher]');
        },

        panelEl() {
            return document.querySelector('[data-helpbot-panel]');
        },

        threadEl() {
            return document.querySelector('[data-helpbot-thread]');
        },

        inputEl() {
            return document.querySelector('[data-helpbot-input]');
        },

        resizeComposer() {
            const el = this.inputEl();
            if (!el || el.offsetParent === null) return;

            el.style.height = 'auto';
            const cs = window.getComputedStyle(el);
            const lineHeight = parseFloat(cs.lineHeight) || 24;
            const padding = parseFloat(cs.paddingTop) + parseFloat(cs.paddingBottom);
            const max = lineHeight * 4 + padding + 2;

            el.style.height = `${Math.min(el.scrollHeight, max)}px`;
            el.style.overflowY = el.scrollHeight > max ? 'auto' : 'hidden';
        },

        scrollThread() {
            const el = this.threadEl();
            if (el) el.scrollTop = el.scrollHeight;
        },
    };
}
