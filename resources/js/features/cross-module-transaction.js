export function boot() {
    const root = document.querySelector('[data-feature-extension="cross-module-transaction"]');
    if (root) root.dataset.ready = 'true';
}
