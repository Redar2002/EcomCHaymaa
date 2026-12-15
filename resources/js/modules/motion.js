// Mouvement : préférences d'accessibilité, apparitions au défilement, envol vers le panier.

export const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const EASE_OUT = 'cubic-bezier(.16, 1, .3, 1)';

/** Fait apparaître en douceur les éléments [data-reveal] lorsqu'ils entrent dans l'écran. */
export function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;
    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-revealed'));
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach((el) => observer.observe(el));
}

/** Icône panier visible (desktop ou mobile). */
const cartIcon = () => [...document.querySelectorAll('[data-cart-icon]')].find((el) => el.offsetParent !== null);

/** Petit rebond de l'icône panier. */
export function bumpCart() {
    const icon = cartIcon();
    if (!icon || prefersReducedMotion()) return;
    icon.animate(
        [{ transform: 'scale(1)' }, { transform: 'scale(1.22)' }, { transform: 'scale(.94)' }, { transform: 'scale(1)' }],
        { duration: 560, easing: 'cubic-bezier(.22, .61, .36, 1)' },
    );
}

/**
 * Envoie une copie visuelle de l'image source vers l'icône panier (Web Animations API).
 * Résout la promesse à l'arrivée ; sans animation si l'utilisateur la refuse.
 */
export function flyToCart(source) {
    const target = cartIcon();
    if (!target || !source || prefersReducedMotion()) return Promise.resolve();

    const from = source.getBoundingClientRect();
    const to = target.getBoundingClientRect();
    if (!from.width || from.bottom < 0 || from.top > window.innerHeight) return Promise.resolve();

    const ghost = source.cloneNode(true);
    ghost.removeAttribute('x-ref');
    ghost.setAttribute('aria-hidden', 'true');
    Object.assign(ghost.style, {
        position: 'fixed', left: `${from.left}px`, top: `${from.top}px`, width: `${from.width}px`, height: `${from.height}px`,
        margin: '0', zIndex: '120', pointerEvents: 'none', objectFit: 'contain', transformOrigin: 'center', transform: 'none',
        opacity: '1', filter: 'drop-shadow(0 18px 24px rgba(23,23,23,.18))',
    });
    document.body.appendChild(ghost);

    const dx = to.left + to.width / 2 - (from.left + from.width / 2);
    const dy = to.top + to.height / 2 - (from.top + from.height / 2);
    const end = Math.max(0.06, 26 / from.width);

    return ghost.animate([
        { transform: 'translate(0, 0) scale(1) rotate(0deg)', opacity: 1 },
        { transform: `translate(${dx * 0.35}px, ${dy * 0.35 - 70}px) scale(${0.25 + end}) rotate(-8deg)`, opacity: 1, offset: 0.45 },
        { transform: `translate(${dx}px, ${dy}px) scale(${end}) rotate(0deg)`, opacity: 0.25 },
    ], { duration: 900, easing: 'cubic-bezier(.55, 0, .25, 1)' }).finished
        .catch(() => {})
        .finally(() => ghost.remove());
}
