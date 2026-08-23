export function boot() {
    const root = document.querySelector('[data-feature-extension="deadlock-reproduction"]');
    if (root) root.dataset.ready = 'true';
}
