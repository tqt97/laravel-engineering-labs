export function boot() {
    const root = document.querySelector('[data-feature-extension="feature-flag-lifecycle"]');
    if (root) root.dataset.ready = 'true';
}
