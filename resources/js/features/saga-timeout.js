export function boot() {
    const root = document.querySelector('[data-feature-extension="saga-timeout"]');
    if (root) root.dataset.ready = 'true';
}
