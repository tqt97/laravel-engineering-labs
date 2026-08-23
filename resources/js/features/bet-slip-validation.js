export function mountBetSlipValidationLab(root) {
    if (!root || root.dataset.featureExtension !== 'bet-slip-validation') return;
    root.dataset.domainLabReady = 'true';
}
