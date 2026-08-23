export function boot() {
    const root = document.querySelector('[data-feature-extension="adaptive-backpressure"]');
    if (root) root.dataset.ready = 'true';
}
