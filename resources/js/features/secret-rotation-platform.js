export function boot() {
    const root = document.querySelector('[data-feature-extension="secret-rotation-platform"]');
    if (root) root.dataset.ready = 'true';
}
