export function mountProofOfDeliveryLab(root) {
    if (!root || root.dataset.featureExtension !== 'proof-of-delivery') return;
    root.dataset.domainLabReady = 'true';
}
