export function mountOddsSnapshotLab(root) {
    if (!root || root.dataset.featureExtension !== 'odds-snapshot') return;
    root.dataset.domainLabReady = 'true';
}
