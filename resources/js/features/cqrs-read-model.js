export function boot() {
    const root = document.querySelector('[data-feature-extension="cqrs-read-model"]');
    if (root) root.dataset.ready = 'true';
}
