export function mountDeliverySlotCapacityLab(root) {
    if (!root || root.dataset.featureExtension !== 'delivery-slot-capacity') return;
    root.dataset.domainLabReady = 'true';
}
