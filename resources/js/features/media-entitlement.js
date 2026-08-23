export function mountMediaEntitlementLab(root) {
    if (!root || root.dataset.featureExtension !== 'media-entitlement') return;
    root.dataset.domainLabReady = 'true';
}
