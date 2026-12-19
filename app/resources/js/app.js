// Alpine ships with Livewire; components register here before it starts.
document.addEventListener('alpine:init', () => {
    // Home "tienda destacada" banner: manual prev/next plus a slow auto-advance
    // that pauses on hover/focus and is skipped entirely for reduced motion.
    window.Alpine.data('banner', (count) => ({
        index: 0,
        count,
        timer: null,
        init() {
            if (this.count > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.start();
            }
        },
        start() {
            this.stop();
            this.timer = setInterval(() => this.next(), 7000);
        },
        stop() {
            clearInterval(this.timer);
            this.timer = null;
        },
        next() {
            this.index = (this.index + 1) % this.count;
        },
        prev() {
            this.index = (this.index + this.count - 1) % this.count;
        },
    }));
});
