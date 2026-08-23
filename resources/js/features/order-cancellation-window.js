export function boot() {
    const root = document.querySelector('[data-feature-extension="order-cancellation-window"]');
    if (root) root.dataset.ready = 'true';
}
