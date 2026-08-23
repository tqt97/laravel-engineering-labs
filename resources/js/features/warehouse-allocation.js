export function boot() {
    const root = document.querySelector('[data-feature-extension="warehouse-allocation"]');
    if (root) root.dataset.ready = 'true';
}
