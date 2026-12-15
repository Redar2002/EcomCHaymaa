// Hero « vêtements flottants » : carrousel circulaire horizontal animé par requestAnimationFrame.
//
// Chaque pièce est placée sur une ellipse : devant = grande, droite, opaque ; côtés = plus petites
// et inclinées ; fond = petites et pâles. Chaque image tend en douceur vers sa position cible
// (interpolation amortie), ce qui garantit des transitions fluides sans saut : rotation automatique,
// glisser-déposer avec inertie, survol et sélection utilisent tous le même moteur.

import { addToBag } from './cart';
import { EASE_OUT, prefersReducedMotion } from './motion';

const TAU = Math.PI * 2;

export default (Alpine) => Alpine.data('garmentStage', (items) => ({
    items,
    selected: null, // index de la pièce présentée
    hovered: null,
    front: 0, // pièce actuellement au premier plan
    view: 0, // visuel affiché pour la pièce sélectionnée
    size: null,
    loading: false,
    error: null,
    dragging: false,

    get current() {
        return this.selected === null ? null : this.items[this.selected];
    },
    get sizeStock() {
        return this.current?.sizes.find((s) => s.size === this.size)?.stock ?? 0;
    },

    init() {
        this.reduced = prefersReducedMotion();
        this.els = [...this.$refs.stage.querySelectorAll('[data-garment]')];
        this.n = this.els.length;
        if (!this.n) return;

        // Mouvement
        this.angle = 0;
        this.speed = 0;
        this.autoSpeed = this.reduced ? 0 : TAU / 70000; // un tour en 70 s
        this.velocity = 0;
        this.goal = null; // angle visé par les flèches / le clavier
        this.pointer = null;
        this.moved = false;
        this.t = 0;
        this.firstFrame = true;
        this.state = this.els.map(() => ({ x: 0, y: 0, s: 0.6, r: 0, o: 0 }));

        this.measure();
        new ResizeObserver(() => this.measure()).observe(this.$refs.stage);

        // N'anime que lorsque le hero est visible et l'onglet actif (économie de batterie).
        this.visible = true;
        new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            this.start();
        }).observe(this.$el);
        document.addEventListener('visibilitychange', () => this.start());

        this.start();
        this.$el.classList.add('is-ready');
    },

    measure() {
        const rect = this.$refs.stage.getBoundingClientRect();
        this.w = rect.width;
        this.h = rect.height;
        this.mobile = rect.width < 768;
    },

    radius() {
        return this.mobile ? this.w * 0.38 : Math.min(this.w * 0.3, 640);
    },

    start() {
        if (this.raf || !this.visible || document.hidden) return;
        this.last = performance.now();
        const frame = (now) => {
            this.raf = null;
            if (!this.visible || document.hidden) return;
            const dt = Math.min(64, now - this.last);
            this.last = now;
            this.tick(dt);
            this.raf = requestAnimationFrame(frame);
        };
        this.raf = requestAnimationFrame(frame);
    },

    tick(dt) {
        const paused = this.selected !== null || this.hovered !== null || this.pointer || this.goal !== null;
        if (this.goal !== null && !this.pointer) {
            const diff = this.goal - this.angle;
            this.angle += this.reduced ? diff : diff * Math.min(1, dt / 180);
            if (Math.abs(diff) < 0.0005) { this.angle = this.goal; this.goal = null; }
        } else if (!this.pointer) {
            // Inertie après un glisser, puis retour progressif à la vitesse de croisière.
            this.angle += this.velocity * dt;
            this.velocity *= Math.pow(0.93, dt / 16);
            if (Math.abs(this.velocity) < 1e-6) this.velocity = 0;
            this.speed += ((paused ? 0 : this.autoSpeed) - this.speed) * Math.min(1, dt / 500);
            this.angle += this.speed * dt;
        }
        this.t += dt;

        const step = TAU / this.n;
        const rx = this.radius();
        const lift = this.h * (this.mobile ? 0.06 : 0.08);
        const smooth = 1 - Math.pow(1 - (this.pointer ? 0.3 : 0.1), dt / 16);
        const ease = this.firstFrame || this.reduced ? 1 : smooth;
        const fade = this.reduced ? 1 : 1 - Math.pow(1 - 0.045, dt / 16); // apparition à l'arrivée
        let best = -2;
        let front = this.front;

        for (let i = 0; i < this.n; i++) {
            const theta = this.angle + i * step;
            const sin = Math.sin(theta);
            const cos = Math.cos(theta);
            const depth = (cos + 1) / 2; // 0 = fond, 1 = premier plan

            let x = sin * rx;
            let y = -(1 - depth) * lift;
            let s = 0.4 + 0.6 * Math.pow(depth, 1.7);
            let r = -sin * 9;
            let o = 0.22 + 0.78 * Math.pow(depth, 1.3);
            let z = Math.round(depth * 100);

            if (!this.reduced) y += Math.sin(this.t / 1700 + i * 1.7) * (this.selected === null ? 7 : 3);
            if (this.hovered === i && this.selected === null) s *= 1.07;

            if (this.selected !== null) {
                if (i === this.selected) {
                    x = this.mobile ? 0 : -this.w * 0.2;
                    y = this.mobile ? -this.h * 0.22 : this.h * 0.01;
                    s = this.mobile ? 0.8 : 1.25;
                    r = 0;
                    o = 1;
                    z = 200;
                } else {
                    s *= 0.7;
                    o *= 0.12;
                }
            }

            if (cos > best) { best = cos; front = i; }

            const st = this.state[i];
            st.x += (x - st.x) * ease;
            st.y += (y - st.y) * ease;
            st.s += (s - st.s) * (this.firstFrame && !this.reduced ? 0.86 : ease);
            st.r += (r - st.r) * ease;
            st.o += (o - st.o) * (this.firstFrame ? (this.reduced ? 1 : 0) : Math.max(fade, ease === 1 ? 1 : 0));

            const el = this.els[i];
            el.style.transform = `translate3d(calc(-50% + ${st.x.toFixed(1)}px), calc(-50% + ${st.y.toFixed(1)}px), 0) rotate(${st.r.toFixed(2)}deg) scale(${st.s.toFixed(3)})`;
            el.style.opacity = st.o.toFixed(3);
            el.style.zIndex = z;
            el.toggleAttribute('inert', this.selected !== null && i !== this.selected);
        }

        this.firstFrame = false;
        if (front !== this.front) this.front = front;
    },

    // ── Glisser (souris / tactile) ──────────────────────────────
    down(event) {
        if (this.selected !== null || (event.pointerType === 'mouse' && event.button !== 0)) return;
        this.pointer = { x: event.clientX, start: event.clientX, t: performance.now() };
        this.moved = false;
        this.velocity = 0;
    },
    move(event) {
        if (!this.pointer) return;
        const now = performance.now();
        const rx = this.radius();
        const delta = (event.clientX - this.pointer.x) / (rx * 1.2);
        this.angle += delta;
        this.velocity = delta / Math.max(8, now - this.pointer.t);
        this.pointer.x = event.clientX;
        this.pointer.t = now;
        if (Math.abs(event.clientX - this.pointer.start) > 6 && !this.moved) {
            this.moved = true;
            this.dragging = true;
        }
    },
    up() {
        if (!this.pointer) return;
        this.pointer = null;
        this.dragging = false;
    },

    // Navigation clavier : flèches pour faire tourner.
    rotate(direction) {
        if (this.selected !== null) return;
        const step = TAU / this.n;
        this.velocity = 0;
        this.speed = 0;
        // Aligne sur la pièce suivante / précédente pour qu'elle arrive bien de face.
        const base = this.goal ?? this.angle;
        this.goal = Math.round(base / step) * step - direction * step;
    },

    // ── Présentation d'une pièce ────────────────────────────────
    pick(index) {
        if (this.moved) { this.moved = false; return; } // c'était un glisser, pas un clic
        if (this.selected === index) return;
        if (this.selected !== null) this.resetView();
        this.selected = index;
        this.hovered = null;
        this.view = 0;
        this.error = null;
        const available = this.current.sizes.filter((s) => s.stock > 0);
        this.size = available.length === 1 ? available[0].size : null;
        this.$nextTick(() => this.$refs.panelTitle?.focus({ preventScroll: true }));
    },

    close() {
        if (this.selected === null) return;
        const index = this.selected;
        this.resetView();
        this.selected = null;
        this.error = null;
        this.$nextTick(() => this.els[index]?.focus({ preventScroll: true }));
    },

    resetView() {
        if (this.view === 0 || this.selected === null) return;
        this.els[this.selected].querySelector('img').src = this.items[this.selected].images[0];
        this.view = 0;
    },

    /** Change le visuel affiché, avec un fondu-glissé (Web Animations API). */
    async showView(j) {
        if (this.selected === null || j === this.view) return;
        const img = this.els[this.selected].querySelector('img');
        if (!this.reduced) {
            await img.animate(
                [{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'translateY(10px) scale(.96)' }],
                { duration: 200, easing: 'ease-in', fill: 'forwards' },
            ).finished.catch(() => {});
        }
        img.src = this.current.images[j];
        this.view = j;
        if (!this.reduced) {
            img.getAnimations().forEach((a) => a.cancel());
            img.animate(
                [{ opacity: 0, transform: 'translateY(-10px) scale(1.03)' }, { opacity: 1, transform: 'none' }],
                { duration: 520, easing: EASE_OUT },
            );
        }
    },

    async add() {
        if (!this.size) {
            this.error = 'Veuillez choisir une taille.';
            return;
        }
        this.loading = true;
        this.error = null;
        try {
            const source = this.els[this.selected].querySelector('img');
            await addToBag(Alpine, { productId: this.current.id, size: this.size, source });
        } catch (e) {
            this.error = e.message;
            Alpine.store('toasts').push(e.message, 'error');
        } finally {
            this.loading = false;
        }
    },
}));
