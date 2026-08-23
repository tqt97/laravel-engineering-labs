export function boot() {
    const root = document.querySelector('[data-feature-extension="cdn-signed-url-rotation"]');
    if (root) root.dataset.ready = 'true';
}
