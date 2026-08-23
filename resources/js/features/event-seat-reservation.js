export function boot() {
    const root = document.querySelector('[data-feature-extension="event-seat-reservation"]');
    if (root) root.dataset.ready = 'true';
}
