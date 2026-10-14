// Reusable open/close state. Use it with x-data="toggle".
export default () => ({
    open: false,

    toggle() {
        this.open = !this.open;
    },
});
