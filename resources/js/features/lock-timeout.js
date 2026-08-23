export function boot() {
    const root = document.querySelector('[data-feature-extension="lock-timeout"]');
    if (root) root.dataset.ready = 'true';
}
