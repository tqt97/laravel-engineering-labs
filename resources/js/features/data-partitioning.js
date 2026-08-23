export function boot() {
    const root = document.querySelector('[data-feature-extension="data-partitioning"]');
    if (root) root.dataset.ready = 'true';
}
