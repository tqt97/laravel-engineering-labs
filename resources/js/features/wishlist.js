export function boot() {
    const root = document.querySelector('[data-feature-extension="wishlist"]');
    if (root) root.dataset.ready = 'true';
}
