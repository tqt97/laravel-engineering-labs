export function boot() {
    const root = document.querySelector('[data-feature-extension="virus-scan-quarantine"]');
    if (root) root.dataset.ready = 'true';
}
