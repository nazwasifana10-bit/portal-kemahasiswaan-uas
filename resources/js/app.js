import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('heroSlider', (slides = []) => ({
    slides,
    current: 0,
    timer: null,

    init() {
        if (this.slides.length > 1) {
            this.timer = setInterval(() => this.next(), 7000);
        }
    },

    destroy() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    },

    go(index) {
        if (!this.slides.length) {
            return;
        }

        this.current = (index + this.slides.length) % this.slides.length;
    },

    next() {
        this.go(this.current + 1);
    },

    prev() {
        this.go(this.current - 1);
    },
}));

window.Alpine = Alpine;

Alpine.start();
