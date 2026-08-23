export function boot() {
    const root = document.querySelector('[data-feature-extension="store-credit"]');
    if (root) root.dataset.ready = 'true';
}
