export function boot() {
    const root = document.querySelector('[data-feature-extension="scheduled-publish"]');
    if (root) root.dataset.ready = 'true';
}
