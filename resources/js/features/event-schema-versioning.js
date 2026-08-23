export function boot() {
    const root = document.querySelector('[data-feature-extension="event-schema-versioning"]');
    if (root) root.dataset.ready = 'true';
}
