export function boot() {
    const root = document.querySelector('[data-feature-extension="tax-calculation"]');
    if (root) root.dataset.ready = 'true';
}
