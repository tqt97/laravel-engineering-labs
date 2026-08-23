export function boot() {
    const root = document.querySelector('[data-feature-extension="download-one-time-token"]');
    if (root) root.dataset.ready = 'true';
}
