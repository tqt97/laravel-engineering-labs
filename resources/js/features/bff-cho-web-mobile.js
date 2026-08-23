export function boot() {
    const root = document.querySelector('[data-feature-extension="bff-cho-web-mobile"]');
    if (root) root.dataset.ready = 'true';
}
