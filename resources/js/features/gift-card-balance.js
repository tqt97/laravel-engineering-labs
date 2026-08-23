export function boot() {
    const root = document.querySelector('[data-feature-extension="gift-card-balance"]');
    if (root) root.dataset.ready = 'true';
}
