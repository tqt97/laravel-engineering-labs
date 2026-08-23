export function boot() {
    const root = document.querySelector('[data-feature-extension="canary-config-rollout"]');
    if (root) root.dataset.ready = 'true';
}
