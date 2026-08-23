export function boot() {
    const root = document.querySelector('[data-feature-extension="event-driven-reservation"]');
    if (root) root.dataset.ready = 'true';
}
