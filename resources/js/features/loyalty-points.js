export function boot() {
    const root = document.querySelector('[data-feature-extension="loyalty-points"]');
    if (root) root.dataset.ready = 'true';
}
