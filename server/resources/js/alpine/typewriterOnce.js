// One-shot typewriter: reveals a heading's characters one at a time.
// Usage: x-data="typewriterOnce()" on the heading element; each character must be
// a <span class="tw-char"> in the DOM (full text always rendered). Only opacity
// changes, so there is no layout shift.
export default function typewriterOnce(options = {}) {
    const typeMs = options.typeMs ?? 40;
    const jitter = options.jitter ?? 6;
    const pauseMs = options.pauseMs ?? 120;

    let timer = null;

    return {
        caret: false,
        done: false,
        started: false,

        init() {
            const reduce = window.matchMedia
                && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const chars = Array.from(this.$el.querySelectorAll('.tw-char'));

            if (reduce) {
                chars.forEach((c) => c.classList.add('tw-shown'));
                this.done = true;
                this.caret = false;
                if (this.$refs.caret) this.$refs.caret.style.display = 'none';
                return;
            }

            // Fail-safe.
            window.setTimeout(() => {
                if (!this.started) {
                    this.started = true;
                    chars.forEach((c) => c.classList.add('tw-shown'));
                    this.done = true;
                    this.caret = false;
                    if (this.$refs.caret) this.$refs.caret.style.display = 'none';
                }
            }, 4000);

            const start = () => {
                if (this.started) return;
                this.started = true;
                this.caret = true;
                this.reveal(chars, 0);
            };

            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            io.unobserve(this.$el);
                            start();
                        }
                    });
                }, { threshold: 0.4 });
                io.observe(this.$el);
            } else {
                start();
            }
        },

        positionCaret(chars, i) {
            const caret = this.$refs.caret;
            if (!caret || i < 0 || i >= chars.length) return;
            const ch = chars[i];
            caret.style.left = (ch.offsetLeft + ch.offsetWidth) + 'px';
            caret.style.top = ch.offsetTop + 'px';
        },

        reveal(chars, i) {
            if (i >= chars.length) {
                this.done = true;
                window.setTimeout(() => { this.caret = false; }, 1200);
                return;
            }

            chars[i].classList.add('tw-shown');
            this.positionCaret(chars, i);

            const ch = chars[i].textContent.trim() || chars[i].textContent;
            let delay = typeMs + Math.floor(Math.random() * jitter);

            const soFar = chars.slice(0, i + 1).map((c) => c.textContent).join('').toLowerCase();
            if (soFar.endsWith('campus') || /[.,!?;:]/.test(ch)) {
                delay += pauseMs;
            }

            timer = window.setTimeout(() => this.reveal(chars, i + 1), delay);
        },

        destroy() {
            window.clearTimeout(timer);
            timer = null;
        },
    };
}
