export function boot() {
    const root = document.querySelector('[data-feature-extension="cache-versioning"]');
    if (root) root.dataset.ready = 'true';
}
