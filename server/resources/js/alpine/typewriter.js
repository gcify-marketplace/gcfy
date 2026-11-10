// Looping typewriter: types a word, pauses, deletes it, then types the next.
// Usage: x-data="typewriter(['CAMPUS','COMMUNITY','COLLEGE'])"; bind with x-text="text".
export default function typewriter(words = [], options = {}) {
    const typeMs = options.typeMs ?? 90;
    const deleteMs = options.deleteMs ?? 50;
    const pauseMs = options.pauseMs ?? 1800;
    let timer = null;

    return {
        text: '',
        wordIndex: 0,
        charIndex: 0,
        deleting: false,

        init() {
            const reduce = window.matchMedia
                && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reduce || words.length === 0) {
                this.text = words[0] ?? '';
                return;
            }

            this.step();
        },

        step() {
            const word = words[this.wordIndex] ?? '';

            if (! this.deleting) {
                this.charIndex++;
                this.text = word.slice(0, this.charIndex);

                if (this.charIndex >= word.length) {
                    this.deleting = true;
                    timer = window.setTimeout(() => this.step(), pauseMs);
                } else {
                    timer = window.setTimeout(() => this.step(), typeMs);
                }

                return;
            }

            this.charIndex--;
            this.text = word.slice(0, Math.max(0, this.charIndex));

            if (this.charIndex <= 0) {
                this.deleting = false;
                this.wordIndex = (this.wordIndex + 1) % words.length;
            }

            timer = window.setTimeout(() => this.step(), deleteMs);
        },

        destroy() {
            window.clearTimeout(timer);
            timer = null;
        },
    };
}
