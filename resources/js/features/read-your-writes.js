export function boot() {
    const root = document.querySelector('[data-feature-extension="read-your-writes"]');
    if (root) root.dataset.ready = 'true';
}
