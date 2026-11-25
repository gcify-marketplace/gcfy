// GC Campus Helpbot widget. Answers come from POST /support/helpbot (HelpbotController);
// this file only renders the conversation and keeps its state.

function newConversationId() {
    return window.crypto?.randomUUID?.() || `c-${Date.now()}-${Math.random().toString(36).slice(2)}`;
}

export default function helpbot(payload = {}) {
    return {
        open: false,
        draft: '',
        messages: [],
        typing: false,
        error: '',
        lastQuestion: '',
        request: null,
        conversationId: newConversationId(),
        usedSuggestions: [],
        opener: null,
        viewportHeight: 0,
        viewportHandlers: null,
        bodyOverflow: null,
        atBottom: true,
        unread: false,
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

        get panelStyle() {
            if (!this.open || !this.isMobile() || !this.viewportHeight) return {};

            return {
                height: `${this.viewportHeight}px`,
                maxHeight: `${this.viewportHeight}px`,
            };
        },

        openPanel(event) {
            this.opener = document.activeElement || this.launcherEl();
            this.open = true;
            this.atBottom = true;
            this.unread = false;
            this.bindViewport();
            if (this.isMobile()) this.lockBodyScroll();

            window.setTimeout(() => {
                this.resizeComposer();
                this.scrollThread();
                const target = this.isTouchDevice() ? this.panelEl() : this.inputEl();
                target?.focus({ preventScroll: true });
            }, 50);
        },

        closePanel() {
            if (!this.open) return;
            this.open = false;
            this.unbindViewport();
            this.unlockBodyScroll();
            this.unread = false;

            const opener = this.opener && this.opener.isConnected ? this.opener : this.launcherEl();
            this.opener = null;
            window.setTimeout(() => opener?.focus({ preventScroll: true }), 50);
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
            this.unread = false;
            this.$nextTick(() => this.scrollThread());

            this.respond(question);
        },

        async respond(question) {
            const controller = new AbortController();
            this.request = controller;

            try {
                const response = await fetch(this.payload.endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || this.payload.csrfToken || '',
                    },
                    body: JSON.stringify({ message: question, conversation_id: this.conversationId }),
                    signal: controller.signal,
                });

                if (response.status === 429) {
                    this.error = 'You are sending messages too fast. Please wait a minute and try again.';
                    return;
                }
                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                const result = await response.json();
                if (this.request !== controller) return; // conversation was reset meanwhile

                this.messages.push({
                    id: this.nextId++,
                    from: 'bot',
                    body: String(result.reply || ''),
                    actions: Array.isArray(result.actions) ? result.actions : [],
                    time: this.nowTime(),
                });
            } catch (e) {
                if (e.name === 'AbortError') return;
                this.error = 'Something went wrong. Please try again.';
            } finally {
                if (this.request === controller) {
                    this.request = null;
                    this.typing = false;
                    this.handleNewMessage();
                }
            }
        },

        retry() {
            if (!this.lastQuestion || this.typing) return;
            this.error = '';
            this.typing = true;
            this.scrollThread();
            this.respond(this.lastQuestion);
        },

        resetConversation() {
            if (this.request) this.request.abort();
            this.request = null;
            this.conversationId = newConversationId();
            this.typing = false;
            this.error = '';
            this.lastQuestion = '';
            this.draft = '';
            this.usedSuggestions = [];
            this.unread = false;
            this.atBottom = true;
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

        handleNewMessage() {
            this.$nextTick(() => {
                this.resizeComposer();
                if (this.isNearBottom()) this.scrollThread();
                else this.unread = true;
            });
        },

        onThreadScroll() {
            this.atBottom = this.isNearBottom();
            if (this.atBottom) this.unread = false;
        },

        isNearBottom() {
            const el = this.threadEl();
            if (!el) return true;

            return el.scrollHeight - el.scrollTop - el.clientHeight < 80;
        },

        jumpToLatest() {
            this.unread = false;
            this.atBottom = true;
            this.$nextTick(() => this.scrollThread());
        },

        isMobile() {
            return window.innerWidth < 640;
        },

        isTouchDevice() {
            return this.isMobile() || window.matchMedia('(pointer: coarse)').matches;
        },

        lockBodyScroll() {
            if (this.bodyOverflow !== null) return;
            this.bodyOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
        },

        unlockBodyScroll() {
            if (this.bodyOverflow === null) return;
            document.body.style.overflow = this.bodyOverflow;
            this.bodyOverflow = null;
        },

        bindViewport() {
            this.unbindViewport();
            if (!window.visualViewport) return;

            const handler = () => {
                this.viewportHeight = Math.floor(window.visualViewport.height);
            };

            handler();
            this.viewportHandlers = { resize: handler, scroll: handler };
            window.visualViewport.addEventListener('resize', handler);
            window.visualViewport.addEventListener('scroll', handler);
            window.addEventListener('resize', handler);
        },

        unbindViewport() {
            if (!this.viewportHandlers) return;

            const { resize, scroll } = this.viewportHandlers;
            if (window.visualViewport) {
                window.visualViewport.removeEventListener('resize', resize);
                window.visualViewport.removeEventListener('scroll', scroll);
            }
            window.removeEventListener('resize', resize);
            this.viewportHandlers = null;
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
