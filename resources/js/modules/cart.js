// Panier : appels AJAX vers le back-office Laravel existant (CartController@store).

import { bumpCart, flyToCart } from './motion';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

export async function request(url, method = 'POST', body = {}) {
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

/**
 * Ajoute un article au panier puis anime l'image `source` vers l'icône panier.
 * Le compteur et la confirmation s'affichent à l'arrivée. Lève une Error en cas de refus du serveur.
 */
export async function addToBag(Alpine, { productId, size, quantity = 1, source = null, url = null }) {
    const endpoint = url || document.body.dataset.cartUrl;
    const data = await request(endpoint, 'POST', { product_id: productId, size, quantity });
    await flyToCart(source);
    Alpine.store('cart').count = data.cart.count;
    bumpCart();
    Alpine.store('toasts').push(data.message, 'success');
    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.cart }));
    return data;
}
