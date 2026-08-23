export function boot() {
    const root = document.querySelector('[data-feature-extension="maintenance-banner"]');
    if (root) root.dataset.ready = 'true';
}
