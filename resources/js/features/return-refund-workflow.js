export function boot() {
    const root = document.querySelector('[data-feature-extension="return-refund-workflow"]');
    if (root) root.dataset.ready = 'true';
}
