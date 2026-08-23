export function boot() {
    const root = document.querySelector('[data-feature-extension="per-tenant-invoice-number"]');
    if (root) root.dataset.ready = 'true';
}
