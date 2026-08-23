export function mountEscrowReleaseLab(root) {
    if (!root || root.dataset.featureExtension !== 'escrow-release') return;
    root.dataset.domainLabReady = 'true';
}
