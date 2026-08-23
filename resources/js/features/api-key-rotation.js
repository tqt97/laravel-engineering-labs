export function boot() {
    const root = document.querySelector('[data-feature-extension="api-key-rotation"]');
    if (root) root.dataset.ready = 'true';
}
