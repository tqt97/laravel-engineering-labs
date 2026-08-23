export function boot() {
    const root = document.querySelector('[data-feature-extension="credit-note"]');
    if (root) root.dataset.ready = 'true';
}
