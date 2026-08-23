export function boot() {
    const root = document.querySelector('[data-feature-extension="secret-pii-encryption"]');
    if (root) root.dataset.ready = 'true';
}
