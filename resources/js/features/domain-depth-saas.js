export function boot() {
    const root = document.querySelector('[data-intermediate-lab="domain-depth-saas"]');
    if (!root) return;
    root.dataset.domainJourneyReady = 'true';
}
