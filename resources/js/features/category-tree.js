export function boot() {
    const root = document.querySelector('[data-feature-extension="category-tree"]');
    if (root) root.dataset.ready = 'true';
}
