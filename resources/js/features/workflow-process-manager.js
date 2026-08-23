export function boot() {
    const root = document.querySelector('[data-feature-extension="workflow-process-manager"]');
    if (root) root.dataset.ready = 'true';
}
