export function mountMonthlyClosingLab(root) {
    if (!root || root.dataset.featureExtension !== 'monthly-closing') return;
    root.dataset.domainLabReady = 'true';
}
