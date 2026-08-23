export function boot() {
    const root = document.querySelector('[data-feature-extension="recently-viewed"]');
    if (root) root.dataset.ready = 'true';
}
