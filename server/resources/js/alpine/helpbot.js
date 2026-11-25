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
        nextId: 1,
        payload,

        init() {
            this.messages.push({
                id: this.nextId++,
                from: 'bot',
                body: this.payload.greeting || '',
                actions: [],
            });
        },

        get quickReplies() {
            return this.messages.length <= 1 && !this.typing ? (this.payload.quickReplies || []) : [];
        },

        openPanel() {
            this.open = true;
            window.setTimeout(() => {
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
            this.messages.push({ id: this.nextId++, from: 'me', body: question, actions: [] });
            this.typing = true;
            this.scrollThread();

            window.setTimeout(() => this.respond(question), Number(this.payload.typingDelayMs) || 0);
        },

        respond(question) {
            try {
                const result = this.match(question);
                this.messages.push({
                    id: this.nextId++,
                    from: 'bot',
                    body: result.reply,
                    actions: result.actions || [],
                });
            } catch (e) {
                this.error = 'Something went wrong. Please try again.';
            } finally {
                this.typing = false;
                this.$nextTick(() => this.scrollThread());
            }
        },

        retry() {
            if (!this.lastQuestion) return;
            this.error = '';
            this.typing = true;
            this.scrollThread();
            window.setTimeout(() => this.respond(this.lastQuestion), Number(this.payload.typingDelayMs) || 0);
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

        scrollThread() {
            const el = this.threadEl();
            if (el) el.scrollTop = el.scrollHeight;
        },
    };
}
