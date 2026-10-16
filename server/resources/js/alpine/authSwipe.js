// Reusable mobile swipe carousel for the auth card (see layouts/guest).
// Track order matches desktop: slide 0 = branding (left), slide 1 = form (right).
// Mobile starts on the form (slide 1); swiping right reveals branding (slide 0).
// Disabled on md+ where the card is a 2-col grid.
export default () => ({
    index: 1,
    drag: 0,
    dragging: false,
    desktop: false,
    mounted: false,
    startX: 0,
    startY: 0,
    axis: null,

    init() {
        const mq = window.matchMedia('(min-width: 768px)');
        const apply = () => {
            this.desktop = mq.matches;
            this.index = 1;
            this.drag = 0;
        };
        apply();
        mq.addEventListener('change', apply);
        this.$nextTick(() => {
            this.mounted = true;
        });
    },

    start(event) {
        if (this.desktop) return;
        const touch = event.touches[0];
        this.startX = touch.clientX;
        this.startY = touch.clientY;
        this.axis = null;
        this.dragging = true;
        this.drag = 0;
    },

    move(event) {
        if (this.desktop || !this.dragging) return;
        const touch = event.touches[0];
        let dx = touch.clientX - this.startX;
        const dy = touch.clientY - this.startY;

        if (this.axis === null) {
            if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
            this.axis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
        }
        if (this.axis !== 'x') return;

        event.preventDefault();

        const atStart = this.index === 0 && dx > 0;
        const atEnd = this.index === 1 && dx < 0;
        if (atStart || atEnd) dx /= 3;

        this.drag = dx;
    },

    end() {
        if (this.desktop) return;

        if (this.axis === 'x') {
            if (this.drag < -50) this.index = 1;
            else if (this.drag > 50) this.index = 0;
        }

        this.drag = 0;
        this.dragging = false;
        this.axis = null;
    },

    go(i) {
        if (this.desktop) return;
        this.index = i;
    },

    get trackStyle() {
        if (this.desktop) return '';
        const transition = this.mounted && !this.dragging ? 'transform 300ms ease' : 'none';
        return `transform: translateX(calc(${-this.index * 100}% + ${this.drag}px)); transition: ${transition};`;
    },
});
