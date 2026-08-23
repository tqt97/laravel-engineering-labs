export function boot() {
    const root = document.querySelector('[data-feature-extension="poison-queue-message"]');
    if (root) root.dataset.ready = 'true';
}
