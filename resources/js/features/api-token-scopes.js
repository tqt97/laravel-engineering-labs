export function boot() {
    const root = document.querySelector('[data-feature-extension="api-token-scopes"]');
    if (root) root.dataset.ready = 'true';
}
