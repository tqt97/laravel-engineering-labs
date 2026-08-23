export function boot() {
    const root = document.querySelector('[data-feature-extension="abandoned-cart-reminder"]');
    if (root) root.dataset.ready = 'true';
}
