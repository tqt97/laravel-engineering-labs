export function boot() {
    const root = document.querySelector('[data-feature-extension="image-processing-jobs"]');
    if (root) root.dataset.ready = 'true';
}
