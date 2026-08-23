export function boot() {
    const root = document.querySelector('[data-feature-extension="multi-tenant-noisy-neighbor"]');
    if (root) root.dataset.ready = 'true';
}
