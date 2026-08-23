export function boot() {
    const root = document.querySelector('[data-feature-extension="distributed-rate-limit"]');
    if (root) root.dataset.ready = 'true';
}
