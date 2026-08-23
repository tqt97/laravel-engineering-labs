export function boot() {
    const root = document.querySelector('[data-feature-extension="so-ia-chi"]');
    if (root) root.dataset.ready = 'true';
}
