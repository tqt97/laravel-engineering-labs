export function boot() {
    const root = document.querySelector('[data-feature-extension="optimistic-vs-pessimistic"]');
    if (root) root.dataset.ready = 'true';
}
