export function boot() {
    const root = document.querySelector('[data-feature-extension="tenant-sharding"]');
    if (root) root.dataset.ready = 'true';
}
