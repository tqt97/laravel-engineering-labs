export function boot() {
    const root = document.querySelector('[data-feature-extension="skip-locked-worker"]');
    if (root) root.dataset.ready = 'true';
}
