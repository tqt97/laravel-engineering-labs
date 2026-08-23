export function mountCommissionCalculationLab(root) {
    if (!root || root.dataset.featureExtension !== 'commission-calculation') return;
    root.dataset.domainLabReady = 'true';
}
