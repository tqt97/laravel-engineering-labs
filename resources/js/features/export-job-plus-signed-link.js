export function boot() {
    const root = document.querySelector('[data-feature-extension="export-job-plus-signed-link"]');
    if (root) root.dataset.ready = 'true';
}
