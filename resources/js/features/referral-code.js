export function boot() {
    const root = document.querySelector('[data-feature-extension="referral-code"]');
    if (root) root.dataset.ready = 'true';
}
