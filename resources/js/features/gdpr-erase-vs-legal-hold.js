export function boot() {
    const root = document.querySelector('[data-feature-extension="gdpr-erase-vs-legal-hold"]');
    if (root) root.dataset.ready = 'true';
}
