export function boot() {
    const root = document.querySelector('[data-feature-extension="tamper-evident-audit"]');
    if (root) root.dataset.ready = 'true';
}
