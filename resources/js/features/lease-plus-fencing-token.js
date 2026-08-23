export function boot() {
    const root = document.querySelector('[data-feature-extension="lease-plus-fencing-token"]');
    if (root) root.dataset.ready = 'true';
}
