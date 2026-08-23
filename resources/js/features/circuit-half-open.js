export function boot() {
    const root = document.querySelector('[data-feature-extension="circuit-half-open"]');
    if (root) root.dataset.ready = 'true';
}
