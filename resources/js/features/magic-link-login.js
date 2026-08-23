export function boot() {
    const root = document.querySelector('[data-feature-extension="magic-link-login"]');
    if (root) root.dataset.ready = 'true';
}
