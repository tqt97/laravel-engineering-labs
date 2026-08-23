export function boot() {
    const root = document.querySelector('[data-feature-extension="contact-form-anti-spam"]');
    if (root) root.dataset.ready = 'true';
}
