// Scroll-triggered reveal: slides content up into view when it enters the viewport.
// Usage: x-data="reveal" on a container; bind visibility with
//   :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
// Optional stagger: data-reveal-delay="150" (ms).
export default () => ({
    shown: false,
    delay: 0,

    init() {
        const el = this.$el;
        const raw = el.getAttribute('data-reveal-delay');
        this.delay = raw ? parseInt(raw, 10) || 0 : 0;

        // Respect reduced-motion preference.
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.shown = true;
            return;
        }

        // Already in the first viewport: show immediately, no animation.
        const rect = el.getBoundingClientRect();
        const inViewport = rect.top < window.innerHeight && rect.bottom > 0;
        if (inViewport) {
            this.shown = true;
            return;
        }

        if (!('IntersectionObserver' in window)) {
            this.shown = true;
            return;
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    window.setTimeout(() => { this.shown = true; }, this.delay);
                    io.unobserve(el);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px 15% 0px' });

        io.observe(el);

        // Safety fallback: never leave content hidden.
        window.setTimeout(() => { this.shown = true; }, 1500 + this.delay);
    },
});
