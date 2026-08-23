export function boot() {
    const root = document.querySelector('[data-feature-extension="bulkhead-isolation"]');
    if (root) root.dataset.ready = 'true';
}
