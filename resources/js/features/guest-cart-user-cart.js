export function boot() {
    const root = document.querySelector('[data-feature-extension="guest-cart-user-cart"]');
    if (root) root.dataset.ready = 'true';
}
