export function boot() {
    const root = document.querySelector('[data-feature-extension="ho-so-plus-avatar"]');
    if (root) root.dataset.ready = 'true';
}
