export function mountRouteStopSequencingLab(root) {
    if (!root || root.dataset.featureExtension !== 'route-stop-sequencing') return;
    root.dataset.domainLabReady = 'true';
}
