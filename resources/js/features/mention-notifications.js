export function boot() {
    const root = document.querySelector('[data-feature-extension="mention-notifications"]');
    if (root) root.dataset.ready = 'true';
}
