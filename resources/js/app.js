import Alpine from 'alpinejs';
import { addToBag, request } from './modules/cart';
import { initReveal } from './modules/motion';
import garmentStage from './modules/garment-stage';

document.documentElement.classList.add('js');

document.addEventListener('alpine:init', () => {
    // Notifications « toast »
    Alpine.store('toasts', {
        items: [],
        push(message, type = 'success') {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => this.remove(id), 4000);
        },
        remove(id) {
            this.items = this.items.filter((t) => t.id !== id);
        },
    });

    // Compteur du panier dans l'en-tête
    Alpine.store('cart', { count: Number(document.body.dataset.cartCount || 0) });

    // Fiche produit : taille, quantité, ajout AJAX (+ envol de l'image principale vers le panier)
    Alpine.data('addToCart', ({ url, productId, sizes, max }) => ({
        size: sizes.length === 1 && sizes[0].stock > 0 ? sizes[0].size : null,
        quantity: 1,
        loading: false,
        error: null,
        get stock() {
            return this.sizes().find((s) => s.size === this.size)?.stock ?? 0;
        },
        get maxQty() {
            return Math.max(1, Math.min(max, this.stock || max));
        },
        sizes() {
            return sizes;
        },
        select(size) {
            this.size = size;
            this.error = null;
            if (this.quantity > this.maxQty) this.quantity = this.maxQty;
        },
        inc() { if (this.quantity < this.maxQty) this.quantity++; },
        dec() { if (this.quantity > 1) this.quantity--; },
        async submit() {
            if (!this.size) {
                this.error = 'Veuillez choisir une taille.';
                return;
            }
            this.loading = true;
            this.error = null;
            try {
                const source = this.$refs.fly || document.querySelector('[data-fly-source]');
                await addToBag(Alpine, { url, productId, size: this.size, quantity: this.quantity, source });
            } catch (e) {
                this.error = e.message;
                Alpine.store('toasts').push(e.message, 'error');
            } finally {
                this.loading = false;
            }
        },
    }));

    // Carte produit : ajout rapide (taille unique → ajout direct, sinon choix de la taille sur l'image)
    Alpine.data('quickAdd', ({ productId, sizes }) => ({
        open: false,
        loading: null,
        get available() {
            return sizes.filter((s) => s.stock > 0);
        },
        trigger() {
            if (this.available.length === 1) return this.add(this.available[0].size);
            this.open = !this.open;
        },
        async add(size) {
            this.loading = size;
            try {
                await addToBag(Alpine, { productId, size, source: this.$refs.fly });
                this.open = false;
            } catch (e) {
                Alpine.store('toasts').push(e.message, 'error');
            } finally {
                this.loading = null;
            }
        },
    }));

    // Galerie produit avec plein écran
    Alpine.data('gallery', (images) => ({
        images,
        current: 0,
        open: false,
        show(i) { this.current = i; },
        next() { this.current = (this.current + 1) % this.images.length; },
        prev() { this.current = (this.current - 1 + this.images.length) % this.images.length; },
    }));

    // Newsletter (AJAX avec repli formulaire classique)
    Alpine.data('newsletter', (url) => ({
        email: '',
        website: '',
        done: false,
        loading: false,
        error: null,
        async submit() {
            this.loading = true;
            this.error = null;
            try {
                const data = await request(url, 'POST', { email: this.email, website: this.website });
                this.done = true;
                Alpine.store('toasts').push(data.message);
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },
    }));

    // Hero interactif de la page d'accueil
    garmentStage(Alpine);
});

window.Alpine = Alpine;
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initReveal);
} else {
    initReveal();
}
