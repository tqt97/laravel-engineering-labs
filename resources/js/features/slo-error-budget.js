export function boot() {
    const root = document.querySelector('[data-feature-extension="slo-error-budget"]');
    if (root) root.dataset.ready = 'true';
}
