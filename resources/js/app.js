import Alpine from 'alpinejs';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

async function request(url, method = 'POST', body = {}) {
    const response = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: method === 'GET' ? undefined : JSON.stringify(body),
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        const message = data.message
            || (data.errors && Object.values(data.errors)[0]?.[0])
            || (response.status === 419 ? 'Votre session a expiré, veuillez recharger la page.' : 'Une erreur est survenue.');
        throw new Error(message);
    }
    return data;
}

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

    // Fiche produit : taille, quantité, ajout AJAX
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
                const data = await request(url, 'POST', { product_id: productId, size: this.size, quantity: this.quantity });
                Alpine.store('cart').count = data.cart.count;
                Alpine.store('toasts').push(data.message, 'success');
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.cart }));
            } catch (e) {
                this.error = e.message;
                Alpine.store('toasts').push(e.message, 'error');
            } finally {
                this.loading = false;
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
});

window.Alpine = Alpine;
Alpine.start();
