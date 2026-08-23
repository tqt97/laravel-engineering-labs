export function boot() {
    const root = document.querySelector('[data-feature-extension="search-projection"]');
    if (root) root.dataset.ready = 'true';
}
