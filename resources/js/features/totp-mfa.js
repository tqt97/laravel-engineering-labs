export function boot() {
    const root = document.querySelector('[data-feature-extension="totp-mfa"]');
    if (root) root.dataset.ready = 'true';
}
