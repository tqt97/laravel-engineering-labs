export function boot() {
    const root = document.querySelector('[data-feature-extension="retry-storm"]');
    if (root) root.dataset.ready = 'true';
}
