export function boot() {
    const root = document.querySelector('[data-feature-extension="zero-downtime-index"]');
    if (root) root.dataset.ready = 'true';
}
