export function boot() {
    const root = document.querySelector('[data-feature-extension="tagging-bai-viet"]');
    if (root) root.dataset.ready = 'true';
}
