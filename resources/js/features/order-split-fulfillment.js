export function mountOrderSplitFulfillmentLab(root) {
    if (!root || root.dataset.featureExtension !== 'order-split-fulfillment') return;
    root.dataset.domainLabReady = 'true';
}
