export function mountSubscriptionSeatLimitLab(root) {
    if (!root || root.dataset.featureExtension !== 'subscription-seat-limit') return;
    root.dataset.domainLabReady = 'true';
}
