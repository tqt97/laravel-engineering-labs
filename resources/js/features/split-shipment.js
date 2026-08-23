export function boot() {
    const root = document.querySelector('[data-feature-extension="split-shipment"]');
    if (root) root.dataset.ready = 'true';
}
