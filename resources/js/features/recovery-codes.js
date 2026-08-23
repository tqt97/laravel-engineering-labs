export function boot() {
    const root = document.querySelector('[data-feature-extension="recovery-codes"]');
    if (root) root.dataset.ready = 'true';
}
