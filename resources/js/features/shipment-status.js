export function mountShipmentStatusLab(root) {
    if (!root || root.dataset.featureExtension !== 'shipment-status') return;
    root.dataset.domainLabReady = 'true';
}
