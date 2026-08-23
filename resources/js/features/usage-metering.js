export function mountUsageMeteringLab(root) {
    if (!root || root.dataset.featureExtension !== 'usage-metering') return;
    root.dataset.domainLabReady = 'true';
}
