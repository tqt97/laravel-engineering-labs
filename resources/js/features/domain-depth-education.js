export function boot() {
    const root = document.querySelector('[data-intermediate-lab="domain-depth-education"]');
    if (!root) return;
    root.dataset.domainJourneyReady = 'true';
}
