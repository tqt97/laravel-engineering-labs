export function boot() {
    const root = document.querySelector('[data-feature-extension="trace-propagation"]');
    if (root) root.dataset.ready = 'true';
}
