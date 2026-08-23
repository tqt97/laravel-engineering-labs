export function boot() {
    const root = document.querySelector('[data-feature-extension="webhook-key-rotation"]');
    if (root) root.dataset.ready = 'true';
}
